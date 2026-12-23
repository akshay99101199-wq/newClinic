<?php

namespace App\Http\Controllers\Admin\Customer;

use App\Http\Controllers\Controller;
use App\Services\IpdCustomerService;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class IpdAppointmentController extends Controller
{
    protected $service;

    public function __construct(IpdCustomerService $service)
    {
        $this->service = $service;
    }

    public function ipdPages($type)
    {
        switch ($type) {
            case 'dashboard':
                $totalPatients = DB::table('ipd_admissions')->count();

                $activePatients = DB::table('ipd_admissions')
                    ->where('status', 'admitted')
                    ->count();

                $todayAdmissions = DB::table('ipd_admissions')
                    ->whereDate('admission_date', Carbon::today())
                    ->count();

                $todayDischarges = DB::table('ipd_admissions')
                    ->whereDate('discharge_date', Carbon::today())
                    ->count();

                // Bed Statistics
                $totalBeds = DB::table('ipd_beds')->count();

                $occupiedBeds = DB::table('ipd_beds')
                    ->where('status', 'occupied')
                    ->count();

                $availableBeds = DB::table('ipd_beds')
                    ->where('status', 'available')
                    ->count();

                $reservedBeds = DB::table('ipd_beds')
                    ->where('status', 'reserved')
                    ->count();

                $occupancyPercentage = $totalBeds > 0
                    ? round(($occupiedBeds / $totalBeds) * 100)
                    : 0;

                // Recent Admissions
                $recentAdmissions = DB::table('ipd_admissions')
                    ->leftJoin('ipd_patients', 'ipd_patients.id', '=', 'ipd_admissions.patient_id')
                    ->select(
                        'ipd_admissions.id',
                        'ipd_admissions.admission_no',
                        'ipd_admissions.admission_date',
                        'ipd_admissions.status',
                        'ipd_patients.name as patient_name'
                    )
                    ->latest('ipd_admissions.created_at')
                    ->limit(5)
                    ->get();

                // IPD Modules
                $modules = [
                    [
                        'title' => 'Appointments',
                        'description' => 'Manage IPD appointments',
                        'icon' => 'fa-calendar-check',
                        'type' => 'appointments',
                        'color' => 'primary'
                    ],
                    [
                        'title' => 'Beds & Wards',
                        'description' => 'Manage beds and wards',
                        'icon' => 'fa-bed',
                        'type' => 'bedswards',
                        'color' => 'success'
                    ],
                    [
                        'title' => 'Treatment / Nursing Log',
                        'description' => 'Patient treatment records',
                        'icon' => 'fa-notes-medical',
                        'type' => 'treatment_nursing',
                        'color' => 'info'
                    ],
                    [
                        'title' => 'Nursing Care',
                        'description' => 'Manage nursing care plans',
                        'icon' => 'fa-user-nurse',
                        'type' => 'nursing_care',
                        'color' => 'warning'
                    ],
                    [
                        'title' => 'Doctor Rounds',
                        'description' => 'Track doctor visits',
                        'icon' => 'fa-user-doctor',
                        'type' => 'doctor_rounds',
                        'color' => 'danger'
                    ],
                    [
                        'title' => 'IPD Billing',
                        'description' => 'Manage patient billing',
                        'icon' => 'fa-file-invoice-dollar',
                        'type' => 'billing',
                        'color' => 'secondary'
                    ],
                    [
                        'title' => 'Discharge Summary',
                        'description' => 'Manage discharge records',
                        'icon' => 'fa-file-medical',
                        'type' => 'discharge_summary',
                        'color' => 'success'
                    ],
                    [
                        'title' => 'IPD Dashboard',
                        'description' => 'View IPD overview',
                        'icon' => 'fa-chart-pie',
                        'type' => 'dashboard',
                        'color' => 'primary'
                    ],
                ];

                return view('portal.ipd.dashboard', compact(
                    'totalPatients',
                    'activePatients',
                    'todayAdmissions',
                    'todayDischarges',
                    'totalBeds',
                    'occupiedBeds',
                    'availableBeds',
                    'reservedBeds',
                    'occupancyPercentage',
                    'recentAdmissions',
                    'modules'
                ));

            case 'appointments':
                return view('portal.comingsoon');
                return view('portal.ipd.appointments');

            case 'bedswards':
                return view('portal.comingsoon');
                return view('portal.ipd.bedswards');

            case 'treatment_nursing':
                return view('portal.comingsoon');
                return view('portal.ipd.nursing');

            case 'nursing_care':
                return view('portal.comingsoon');
                return view('portal.ipd.nursingcare');

            case 'doctor_rounds':
                return view('portal.comingsoon');
                return view('portal.ipd.doctorrounds');

            case 'billing':
                return view('portal.comingsoon');
                return view('portal.ipd.billings');

            case 'discharge_summary':
                return view('portal.comingsoon');
                return view('portal.ipd.dischargesummary');

            default:
                return view('portal.404');
        }
    }
}
