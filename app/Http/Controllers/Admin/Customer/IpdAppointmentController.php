<?php

namespace App\Http\Controllers\Admin\Customer;

use App\Http\Controllers\Controller;
use App\Services\IpdCustomerService;
use Exception;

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
                return view('portal.ipd.dashboard');

            case 'appointments':
                return view('portal.ipd.appointments');

            case 'bedswards':
                return view('portal.ipd.bedswards');

            case 'treatment_nursing':
                return view('portal.ipd.nursing');
            
            case 'nursing_care':
                return view('portal.ipd.nursingcare');

            case 'doctor_rounds':
                return view('portal.ipd.doctorrounds');

            case 'billing':
                return view('portal.ipd.billings');

            case 'discharge_summary':
                return view('portal.ipd.dischargesummary');

            default:
                abort(404);
        }
    }
}