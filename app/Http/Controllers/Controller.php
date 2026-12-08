<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Models\Room;
use App\Models\RoomForRents;
use App\Models\IncomeExpenses;
use App\Models\RentBill;
use App\Models\Receipt;
use App\Models\Renter;
use App\Models\Contract;
use App\Models\PaymentList;
use Carbon\Carbon;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    public function get_summary_menu(){

        if(!@$branch_id){
            $branch_id = session("branch_id");
        }
        $overdue_bill = RentBill::whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('ref_type_id', 1)
                                        ->whereNotIn('ref_status_id', [3, 5])
                                        ->get()->count();

        $booking_room = Room::whereHas('floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('status', 1)
                                        ->get()->count();

        $data['overdue_bill'] = $overdue_bill;
        $data['booking_room'] = $booking_room;

        return $data;
    }
    public function summary($branch_id, $month = null, $year = null)
    {
        if(!$branch_id){
            $branch_id = session("branch_id");
        }
        // ถ้าระบุเดือน/ปีมา ให้ยึดตามนั้น (เช่น dashboard ที่ต้องการดูเดือนก่อนหน้า)
        $lastMonth = ($month && $year) ? Carbon::createFromDate($year, $month, 1) : Carbon::now();

// ------------------------------------------------------------------------------------- //
        // ยอดชำระเงินทั้งหมด
        $all_receipt = Receipt::with('payment_list')->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                                        ->get()
                                        ->sum(function ($receipt) {
                                            return $receipt->total_amount; // <-- ใช้ accessor ได้ที่นี่
                                        });

// ------------------------------------------------------------------------------------- //
        // ยอดชำระเงิน ค่าปรับ ทั้งหมด
        $all_receipt_fine = Receipt::with('payment_list_fine')->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                                        ->get()
                                        ->sum(function ($receipt) {
                                            return $receipt->total_fine_amount; // <-- ใช้ accessor ได้ที่นี่
                                        });

// ------------------------------------------------------------------------------------- //
        // ยอดชำระเงิน ทั้งหมด ไม่รวม ค่าปรับ
        $all_receipt_not_fine = Receipt::with('payment_list_not_fine')->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                                        ->get()
                                        ->sum(function ($receipt) {
                                            return $receipt->total_not_fine_amount; // <-- ใช้ accessor ได้ที่นี่
                                        });
        
// ------------------------------------------------------------------------------------- //
        // จ่ายตรงเวลา / จ่ายล่าช้าแบบนัดเวลา / จ่ายล่าช้าแบบไม่ได้นัดเวลา
        // ล่าช้า 2 แบบ แยกตามค่าปรับที่ตั้งในบิล (Receipt::paymentTimingType) ไม่ใช้ payment_on_time 2/3 ที่บันทึกไว้
        $rent_receipts = Receipt::with(['payment_list', 'invoice'])->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        });
        if($month){
            $rent_receipts = $rent_receipts->whereHas('invoice', function ($q) use ($year, $month) {
                                                $q->where('year', $year)
                                                    ->where('month', $month);
                                            });
        }
        $rent_receipts = $rent_receipts->where('ref_type_id', 1)
                                        ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                                        ->get()
                                        ->groupBy(fn ($receipt) => $receipt->paymentTimingType());
        $sum_timing = fn ($type) => $rent_receipts->get($type, collect())->sum(fn ($receipt) => $receipt->total_amount);

        $all_receipt_on_time               = $sum_timing(1);
        $all_receipt_late_with_appointment = $sum_timing(2);
        $all_receipt_late                  = $sum_timing(3);

// ------------------------------------------------------------------------------------- //
        // ยอดเรียกเก็บเงิน ทั้งหมด
        $all_invoice = RentBill::with('payment_list')->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->whereIn('ref_status_id', [2,4,5,7])
                                        ->get()
                                        ->sum(function ($invoice) {
                                            return $invoice->total_amount; // <-- ใช้ accessor ได้ที่นี่
                                        });

// ------------------------------------------------------------------------------------- //
        // ยอดรอคอนเฟิร์ม / คอนเฟิร์มแล้ว (ใช้ร่วมกับหน้า /bill ผ่าน summary_confirm)
        [
            'confirm_by_employee'       => $total_confirm_by_employee,
            'confirm_by_ceo'            => $confirm_by_ceo,
            'cash_wait_for_confirm'     => $cash_wait_for_confirm,
            'transfer_wait_for_confirm' => $transfer_wait_for_confirm,
        ] = $this->summary_confirm($branch_id);

// ------------------------------------------------------------------------------------- //
        $all_receipt_last_month = Receipt::with('payment_list')
                                        ->whereHas('invoice', function ($q) use ($lastMonth) {
                                            $q->where('year', $lastMonth->year)
                                                ->where('month', $lastMonth->month);
                                        })
                                        ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('ref_type_id', 1)
                                        // ->where('ref_status_id', 5)
                                        ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                                        ->get()
                                        ->sum(function ($receipt) {
                                            return $receipt->total_amount; // <-- ใช้ accessor ได้ที่นี่
                                        });

// ------------------------------------------------------------------------------------- //
        $confirm_by_ceo_this_month = RentBill::with('payment_list')->where('month', explode('-', date('m-Y'))[0])           //
                                                ->where('year', explode('-', date('m-Y'))[1])->where('ref_status_id', 5)      //
                                                ->get()->sum('total_amount');
// ------------------------------------------------------------------------------------- //
        $all_rent_bill_last_month = RentBill::with('payment_list')->where('month', explode('-', date('m-Y'))[0])            //
                                                ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                                    $query->where('ref_branch_id', $branch_id);
                                                })
                                                ->whereIn('ref_status_id', [2,4,5,7])
                                                ->where('year', explode('-', date('m-Y'))[1])       //
                                                ->where('ref_type_id', 1)->get()->sum('total_amount');

// ------------------------------------------------------------------------------------- // เงินสดคอนเฟิร์มแล้ว
        $cash = Receipt::with('payment_list')
                        ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                            $query->where('ref_branch_id', $branch_id);
                        })
                        ->where('ref_type_id', 1)
                        ->where('payment_channel', 1)
                        ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                        ->whereHas('invoice', function ($query) use ($month, $year) {
                                $query->where('ref_status_id', 5);
                            });
        if($month){
            $cash = $cash->whereHas('invoice', function ($query) use ($month, $year) {
                                $query->where('month', $month)
                                    ->where('year', $year);
                            });
        }
        $cash = $cash->get()
                        ->sum(function ($receipt) {
                            return $receipt->total_amount; // <-- ใช้ accessor ได้ที่นี่
                        });
// -------------------------------------------------------------------------------------
        $transfer =RentBill::with('payment_list')
                                        ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('ref_type_id', 1)
                                        // ->where('payment_channel', 1)
                                        ->where('ref_status_id', 2);
        if($month){
            $transfer = $transfer->where('month', $month)
                                    ->where('year', $year);
        }
        $transfer = $transfer->get()
                            ->filter(function ($bill) {
                                return $bill->total_not_discount_amount >= $bill->total_amount;
                            })
                            ->sum('total_paid_transfer');


        $all_renter = Renter::join('room_for_rents', 'renters.id', '=', 'room_for_rents.ref_renter_id')
                            ->join('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                            ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                            ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                            ->distinct('renters.id')
                            ->where('buildings.ref_branch_id', $branch_id)
                            ->count();

        // ห้องมีผู้เช่า / จอง / ว่าง / ค้างชำระ (ใช้ร่วมกับหน้า branch/manage ผ่าน summary_room_status)
        [
            'all_renter_for_room' => $all_renter_for_room,
            'all_booking_room'    => $all_booking_room,
            'vacant_room'         => $vacant_room,
            'overdueRoomCount'    => $overdueRoomCount,
        ] = $this->summary_room_status($branch_id);

        // $all_booking_room = RoomForRents::join('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
        //                                 ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
        //                                 ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
        //                                 ->where('rooms.status', 1)
        //                                 ->where('buildings.ref_branch_id', $branch_id)
        //                                 ->distinct('rooms.id')
        //                                 ->count();
        
        $all_booking_rented = Room::whereHas('floor.building', function ($query) use ($branch_id) {
                                        $query->where('ref_branch_id', $branch_id);
                                    })
                                    ->where('rooms.status', 2)->count();


        $all_room = Room::join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                            ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                            ->where('buildings.ref_branch_id', $branch_id)->count();

// บิลค่าเช่าทั้งหมด
        $all_overdue = RentBill::join('room_for_rents', 'rent_bills.ref_room_for_rent_id', '=', 'room_for_rents.id')
                                ->join('rooms', 'room_for_rents.ref_room_id', '=', 'rooms.id')
                                ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                                ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                                ->where('buildings.ref_branch_id', $branch_id)
                                ->whereIn('rent_bills.ref_status_id', [2, 7])
                                ->distinct()
                                ->count('rooms.id'); // ✅ ใช้ count กับคอลัมน์ตรง ๆ
// ยอดบิลค่าเช่าห้องทั้งหมด เดือน ล่าสุด
        $all_rent_bill_invoice_last_month = RentBill::with('payment_list')->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                                $query->where('ref_branch_id', $branch_id);
                                            })
                                            ->where('year', $lastMonth->year)
                                            ->where('month', $lastMonth->month)
                                            ->whereIn('ref_status_id', [2, 4, 5, 7])
                                            ->where('ref_type_id', 1)
                                            ->get()
                                            ->sum(function ($invoice) {
                                                return $invoice->total_amount; // <-- ใช้ accessor ได้ที่นี่
                                            });
                                            
        $overdueData_1 = $all_rent_bill_invoice_last_month-$all_receipt_last_month;

        // รวมยอดค้างชำระทั้งหมด (ใช้ร่วมกับหน้า /dashboard/overdue ผ่าน summary_overdue_amount)
        $overdueTotalAmount = $this->summary_overdue_amount($branch_id);
// บิลค่าเช่าค้างชำระทั้งหมด               

        $data['percent'] = 0; // อัตราเข้าพัก
        if ($all_room > 0) {
            $data['percent'] = number_format((100/$all_room)*$all_booking_rented, 2); // อัตราเข้าพัก
        }
        
        $data['all_receipt'] = number_format($all_receipt); // ยอดชำระเงินทั้งหมด
        $data['all_receipt_fine'] = number_format($all_receipt_fine); // ยอดชำระเงิน ค่าปรับ ทั้งหมด
        $data['all_receipt_not_fine'] = number_format($all_receipt_not_fine); // ยอดชำระเงิน ทั้งหมด ไม่รวม ค่าปรับ
        $data['all_invoice'] = number_format($all_invoice); // ยอดเรียกเก็บเงินทั้งหมด
        $data['outstanding_balance'] = number_format($all_invoice - $all_receipt_not_fine); // ยอดค้างชำระทั้งหมด
        $data['all_receipt_last_month'] = $all_receipt_last_month;
        $data['confirm_by_employee'] = number_format($total_confirm_by_employee).' บาท'; // ชำระเงินโดยพนักงาน
        $data['confirm_by_ceo'] = number_format($confirm_by_ceo).' บาท'; // ชำระเงินโดยผู้บริหาร
        $data['confirm_by_ceo_this_month'] = number_format($confirm_by_ceo_this_month); // ชำระเงินโดยผู้บริหาร
        $data['all_rent_bill_last_month'] = $all_rent_bill_last_month; // ชำระเงินโดยผู้บริหาร
        $data['overdue_this_month'] = $overdueData_1; // ชำระเงินโดยผู้บริหาร
        $data['confirm_by_employee_confirm_by_ceo'] = number_format($total_confirm_by_employee + $confirm_by_ceo).' บาท'; // ชำระเงินหลังคอนเฟิร์ม
        $data['transfer'] = $transfer; // เงินโอน
        $data['transfer_wait_for_confirm'] = $transfer_wait_for_confirm; // เงินโอน
        $data['cash'] = $cash; // เงินสด
        $data['cash_wait_for_confirm'] = $cash_wait_for_confirm; // เงินสด

        $data['all_renter_for_room'] = $all_renter_for_room; // จำนวนห้องไม่ว่าง
        $data['all_renter'] = $all_renter; // ผู้เช่า
        $data['all_booking_room'] = $all_booking_room; // ห้องจอง
        $data['all_overdue'] = $all_overdue; // ห้องค้างชำระ
        $data['overdueRoomCount'] = $overdueRoomCount; // จำนวนห้องค้างชำระ
        $data['overdueTotalAmount'] = $overdueTotalAmount; // รวมยอดค้างชำระทั้งหมด
        $data['vacant_room'] = $vacant_room; // ห้องว่าง
        $data['all_receipt_on_time'] = $all_receipt_on_time; // ห้องว่าง
        $data['all_receipt_late_with_appointment'] = $all_receipt_late_with_appointment; // ห้องว่าง
        $data['all_receipt_late'] = $all_receipt_late; // ห้องว่าง
        return $data;
    }

    // ห้องมีผู้เช่า / จอง / ว่าง / ค้างชำระ — ใช้ทั้งใน summary() และหน้า branch/manage (BranchController::manage)
    // แยกออกมาเพื่อให้หน้า branch/manage ไม่ต้องคำนวณทั้ง summary() ที่ช้า
    public function summary_room_status($branch_id)
    {
        $all_renter_for_room = Contract::join('rooms', 'contracts.ref_room_id', '=', 'rooms.id')
                            ->join('floors', 'rooms.ref_floor_id', '=', 'floors.id')
                            ->join('buildings', 'floors.ref_building_id', '=', 'buildings.id')
                            ->distinct('rooms.id')
                            ->where('buildings.ref_branch_id', $branch_id)
                            ->count();

        $all_booking_room = Room::whereHas('floor.building', function ($query) use ($branch_id) {
                                        $query->where('ref_branch_id', $branch_id);
                                    })
                                    ->where('rooms.status', 1)->count();

        $vacant_room = Room::whereHas('floor.building', function ($query) use ($branch_id) {
                                $query->where('ref_branch_id', $branch_id);
                            })
                            ->where('status', 0)->count();

// บิลค้างชำระทั้งหมด
        $overdueData = RentBill::with(['payment_list', 'receipt.payment_list'])
                                ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                    $query->where('ref_branch_id', $branch_id);
                                })
                                ->whereIn('ref_status_id', [2, 4, 5, 7])
                                ->where('ref_type_id', 1)
                                ->get()
                                ->filter(function ($bill) {

                                    // total ของ RentBill
                                    $billTotal = $bill->total_amount;

                                    // total ของ Receipt (hasMany) - ไม่นับใบเสร็จที่ยกเลิก
                                    $receiptTotal = $bill->receipt?->where('ref_status_id', '!=', 6)->sum(fn ($r) => $r->total_amount) ?? 0;

                                    return $billTotal > $receiptTotal;
                                });

        return [
            'all_renter_for_room' => $all_renter_for_room, // จำนวนห้องไม่ว่าง
            'all_booking_room'    => $all_booking_room, // ห้องจอง
            'vacant_room'         => $vacant_room, // ห้องว่าง
            'overdueRoomCount'    => $overdueData->pluck('ref_room_id')->unique()->count(), // จำนวนห้องค้างชำระ
        ];
    }

    // รวมยอดค้างชำระทั้งหมด (ยอดบิลค่าเช่า - ยอดใบเสร็จค่าเช่า) — ใช้ทั้งใน summary() และหน้า /dashboard/overdue
    // แยกออกมาเพื่อให้หน้า /dashboard/overdue ไม่ต้องคำนวณทั้ง summary() ที่ช้า
    public function summary_overdue_amount($branch_id)
    {
        // ยอดชำระเงิน ค่าเช่าห้อง ทั้งหมด
        $all_rent_bill_receipt = Receipt::with('payment_list')->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('ref_type_id', 1)
                                        ->where('ref_status_id', '!=', 6) // ไม่นับใบเสร็จที่ยกเลิก
                                        ->get()
                                        ->sum(function ($receipt) {
                                            return $receipt->total_amount; // <-- ใช้ accessor ได้ที่นี่
                                        });

        // ยอดบิลค่าเช่าห้องทั้งหมด
        $all_rent_bill_invoice = RentBill::with('payment_list')->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                                $query->where('ref_branch_id', $branch_id);
                                            })
                                            ->whereIn('ref_status_id', [2, 4, 5, 7])
                                            ->where('ref_type_id', 1)
                                            ->get()
                                            ->sum(function ($invoice) {
                                                return $invoice->total_amount; // <-- ใช้ accessor ได้ที่นี่
                                            });

        return $all_rent_bill_invoice - $all_rent_bill_receipt;
    }

    // ยอดรอคอนเฟิร์ม / คอนเฟิร์มแล้ว — ใช้ทั้งใน summary() และหน้า /bill (BillController::bill_summary)
    // แยกออกมาเพื่อให้หน้า /bill ไม่ต้องคำนวณทั้ง summary() ที่ช้า (N+1 หลายพัน query)
    public function summary_confirm($branch_id)
    {
        $total_confirm_by_employee = Receipt::with('payment_list')
                                        ->where('ref_status_id', 2)
                                        ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->get()
                                        // ->filter(function ($bill) {
                                        //     return $bill->total_amount;
                                        // })
                                        ->sum('cash_in_amount'); // ใบย้ายออก: คืนเงินประกัน = ลบ, เก็บเงินเพิ่ม = บวก

// ------------------------------------------------------------------------------------- //
        $confirm_by_ceo = Receipt::with('payment_list')->where('ref_status_id', 5)
                                        ->where('clear_balances', 0)
                                        ->whereIn('payment_channel', [1, 2]) // เฉพาะเงินสด(1)+โอน(2) ไม่นับช่อง 3 หักจากเงินประกัน (ไม่ใช่เงินเข้าบัญชีจริง)
                                        ->whereIn('ref_type_id', [1,2,3,7,8]) // 7 = ใบย้ายออก (เงินที่เก็บ/คืนตอนเช็คเอาท์ด้วยเงินสด/โอน), 8 = ใบเสร็จย้ายห้อง
                                        ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->get()
                                        ->sum(function ($receipt) {
                                            // type 7 (สรุปย้ายออก): total เป็นลบเมื่อเก็บเงินเพิ่ม (เงินเข้า) จึงกลับเครื่องหมาย
                                            return $receipt->cash_in_amount; // ยกเว้นผู้เช่าหนี: ยอดบวก = หอพักได้รับเงินประกัน (ไม่กลับเครื่องหมาย)
                                        });

// ------------------------------------------------------------------------------------- // เงินสดรอคอนเฟิร์ม
        $cash_wait_for_confirm = Receipt::with('payment_list')
                                        ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('payment_channel', 1)
                                        ->where('ref_status_id', 2)
                                        ->get()
                                        ->filter(function ($bill) {
                                            return $bill->total_amount;
                                        })
                                        ->sum('cash_in_amount');

// ------------------------------------------------------------------------------------- // เงินโอนรอคอนเฟิร์ม
        $transfer_wait_for_confirm = Receipt::with('payment_list')
                                        ->whereHas('room.floor.building', function ($query) use ($branch_id) {
                                            $query->where('ref_branch_id', $branch_id);
                                        })
                                        ->where('payment_channel', 2)
                                        ->where('ref_status_id', 2)
                                        ->get()
                                        ->filter(function ($bill) {
                                            return $bill->total_amount;
                                        })
                                        ->sum('cash_in_amount');

        return [
            'confirm_by_employee'       => $total_confirm_by_employee,
            'confirm_by_ceo'            => $confirm_by_ceo,
            'cash_wait_for_confirm'     => $cash_wait_for_confirm,
            'transfer_wait_for_confirm' => $transfer_wait_for_confirm,
        ];
    }

    /**
     * รายรับของใบเสร็จค่าประกัน (ใช้กับใบเสร็จที่สร้างผ่าน DB::table เช่น หน้านำเข้า Excel)
     * กติกา: ใบเสร็จทุกประเภทต้องมีรายรับ-รายจ่าย ยกเว้น ใบเสร็จย้ายออก (4) และใบเสร็จคืนเงินประกัน (6)
     * ยอดเงินหน้ารายรับ-รายจ่ายอ่านจากรายการในใบเสร็จ จึงเก็บ amount = 0 เหมือน insert_receipt
     * คืนค่า id ของ income_expenses
     */
    protected function insert_deposit_income($receipt_id, $room_id, $renter_id, $branch_id, $user_id, $date)
    {
        $renter = Renter::find($renter_id);

        return DB::table('income_expenses')->insertGetId([
            'type'            => 1, // 1 = รายรับ
            'label'           => 'ใบเสร็จค่าประกันห้อง',
            'amount'          => 0,
            'date'            => $date,
            'time'            => '00:00:00',
            'name'            => $renter ? $renter->fullName() : null,
            'address'         => $renter ? $renter->fullThaiAddress() : null,
            'id_card_number'  => $renter->id_card_number ?? null,
            'phone'           => $renter->phone ?? null,
            'ref_category_id' => 2, // 2 = เงินประกัน
            'ref_room_id'     => $room_id,
            'ref_receipt_id'  => $receipt_id,
            'ref_branch_id'   => $branch_id,
            'ref_user_id'     => $user_id,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
    }

    public function summary_calculate()
    {
        $income = IncomeExpenses::with(['receipt_payment_list', 'receipt'])->where('ref_branch_id', session("branch_id"))->where('type', 1)->get()
                                    ->sum(function ($item) {
                                        return $item->getTotalFromPaymentList();
                                    });
        $income_2 = PaymentList::whereHas('receipt.room.floor.building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                // ->whereHas('receipt', function ($query) {
                                //     $query->where('ref_type_id', 2);
                                // })
                                // ->where('discount', 0)->sum('price')-PaymentList::whereHas('receipt.room.floor.building', function ($query) {
                                //     $query->where('ref_branch_id', session("branch_id"));
                                // })
                                // ->whereHas('receipt', function ($query) {
                                //     $query->where('ref_type_id', 2);
                                // })
                                ->where('discount', 0)->sum('price');
                                
        $income_3 = PaymentList::whereHas('receipt.room.floor.building', function ($query) {
                                    $query->where('ref_branch_id', session("branch_id"));
                                })
                                ->whereHas('receipt', function ($query) {
                                    $query->where('ref_type_id', 2);
                                })
                                ->where('discount', 1)->sum('price');
        
        $expenses = IncomeExpenses::where('type', 2)->where('ref_branch_id', session("branch_id"))->sum('amount');

        $data['income'] = $income;
        $data['income_3'] = $income_3;
        $data['expenses'] = $expenses;
        $data['total'] = $income-$expenses;
        return $data;
    }

    /**
     * ยอดสรุปของหน้า รายรับ-รายจ่าย ตามสิทธิ์ดูของผู้ใช้
     * ยอดที่ไม่มีสิทธิ์ดูเป็น null (view แสดง "-") และยอดรวมต้องดูได้ทั้งสองฝั่ง ไม่งั้นจะคำนวณย้อนกลับได้
     */
    public function income_expenses_summary($request = null)
    {
        if ($request) {
            // ยอดตาม filter ของหน้า (สูตรเดียวกับ summary_calculate: รายรับ = รายการในใบเสร็จ, รายจ่าย = amount)
            $base = IncomeExpenses::where('ref_branch_id', session("branch_id"))->filter($request);
            $income = (clone $base)->with(['receipt_payment_list', 'receipt'])->where('type', 1)->get()
                                   ->sum(function ($item) {
                                       return $item->getTotalFromPaymentList();
                                   });
            $expenses = (clone $base)->where('type', 2)->sum('amount');

            $data['income'] = $income;
            $data['income_3'] = null;
            $data['expenses'] = $expenses;
            $data['total'] = $income - $expenses;
        } else {
            $data = $this->summary_calculate();
        }
        $can_view_income = IncomeExpenses::can_view_type(IncomeExpenses::TYPE_INCOME);
        $can_view_expenses = IncomeExpenses::can_view_type(IncomeExpenses::TYPE_EXPENSES);

        if (!$can_view_income) {
            $data['income'] = null;
            $data['income_3'] = null;
        }
        if (!$can_view_expenses) {
            $data['expenses'] = null;
        }
        if (!$can_view_income || !$can_view_expenses) {
            $data['total'] = null;
        }

        return $data;
    }

    // แปลงจำนวนเงินเป็นข้อความบาทภาษาไทย เช่น 5000 -> "ห้าพันบาทถ้วน"
    // (ตั้งชื่อไม่ให้ชนกับ convertToThaiBaht ที่เป็น private ใน PDFController)
    public function bahtToThaiText($number)
    {
        $number = number_format((float) $number, 2, '.', '');
        [$int, $dec] = explode('.', $number);

        $result = $this->numberToThaiText($int) . 'บาท';

        if ($dec == '00') {
            $result .= 'ถ้วน';
        } else {
            $result .= $this->numberToThaiText($dec) . 'สตางค์';
        }
        if ($result == 'บาทถ้วน') {
            $result = "ศูนย์$result";
        }
        return $result;
    }

    public function numberToThaiText($number)
    {
        $is_negative = $number < 0;
        $number = abs((int)$number);

        $position_call = ["", "สิบ", "ร้อย", "พัน", "หมื่น", "แสน", "ล้าน"];
        $number_call = ["", "หนึ่ง", "สอง", "สาม", "สี่", "ห้า", "หก", "เจ็ด", "แปด", "เก้า"];
        $number = (string)$number;

        $result = '';
        $len = strlen($number);

        for ($i = 0; $i < $len; $i++) {
            $num = $number[$i];
            $pos = $len - $i - 1;

            if ($num == 0) continue;

            if ($pos == 0 && $num == 1 && $len > 1) {
                $result .= 'เอ็ด';
            } elseif ($pos == 1 && $num == 2) {
                $result .= 'ยี่' . $position_call[$pos];
            } elseif ($pos == 1 && $num == 1) {
                $result .= $position_call[$pos];
            } else {
                $result .= $number_call[$num] . $position_call[$pos];
            }
        }

        return $is_negative ? 'ลบ' . $result : $result;
    }
}
