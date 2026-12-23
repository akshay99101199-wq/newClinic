<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Company;
use App\Models\Country;
use App\Models\Department;
use App\Models\GroupMaster;
use App\Models\LedgerMaster;
use App\Models\Patient;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CommonController extends Controller
{
    public function viewPages($type,$id=null    )
    {
        switch ($type) {
            case 'company':
                return view('portal.company.index');
                break;
            case 'roles':
                return view('portal.role.index');
                break;
            case 'employee':
                 $data['branches'] = Company::where('status', 'active')->where('id','!=','1')->get();
                $data['countries'] = Country::orderBy('id','ASC')->get();
                $data['states'] = State::orderBy('id','ASC')->get();
                $data['cities'] = City::orderBy('id','ASC')->get();
                $data['roles'] = Role::whereNotIn('id', [1, 2])->get();
                $data['departments'] = Department::orderBy('id','ASC')->get();
                $data['users'] = User::with('clinic')->where('role_id', '!=', '1')->orderBy('id', 'DESC')->get();
                 // Group permissions by module
                $allPerms = DB::table('assign_perimissions')->get();
                
                $grouped = [];
                foreach ($allPerms as $p) {
                    if (strpos($p->module_name, '.') !== false) {
                        [$module, $action] = explode('.', $p->module_name);
                        $grouped[$module][] = $action;
                    }
                }
                $data['groupedPermissions'] = $grouped;
                return view('portal.user.index',$data);
                break;
            case 'department':
                 return view('portal.department.index');
                break;

            case 'addemployee':
                $data['branches'] = Company::where('status', 'active')->where('id','!=','1')->get();
                $data['countries'] = Country::orderBy('id','ASC')->get();
                $data['states'] = State::orderBy('id','ASC')->get();
                $data['cities'] = City::orderBy('id','ASC')->get();
                $data['roles'] = Role::whereNotIn('id', [1, 2])->get();
                $data['departments'] = Department::orderBy('id','ASC')->get();
                $data['users'] = User::with('clinic')->where('role_id', '!=', '1')->orderBy('id', 'DESC')->get();
                // dd($data);
                return view('portal.user.create',$data);
                break;
                case 'editEmployee':
                    if (!$id) {
                        abort(404, 'Employee ID is required');
                    }

                    $employee = User::where('id', $id)->where('role_id', '!=', 1)->first();
                    if (!$employee) {
                        abort(404, 'Employee not found');
                    }

                    $data['branches'] = Company::where('status', 'active')->where('id', '!=', 1)->get();
                    $data['countries'] = Country::orderBy('id', 'ASC')->get();
                    $data['states'] = State::orderBy('id', 'ASC')->get();
                    $data['cities'] = City::orderBy('id', 'ASC')->get();
                    $data['roles'] = Role::where('id', '!=', 1)->get();
                    $data['departments'] = Department::orderBy('id', 'ASC')->get();
                    $data['users'] = User::with('clinic')->where('role_id', '!=', 1)->orderBy('id', 'DESC')->get();
                    $data['data'] = $employee;
                    return view('portal.user.edituser', $data);
                    break;
            case 'opddashboard':
                    return view('portal.opd.index');
                break;
            case 'opdappointment':
                $data['branches'] = Company::where('status', 'active')->where('id', '!=', 1)->get();
                $data['users'] = User::with('clinic')->where('role_id', '!=', "2")->orderBy('id', 'DESC')->get();
                $data['banks'] = LedgerMaster::where('group_code','GR002')->where('status','1')->get();
                return view('portal.opd.appointment',$data);
            break;
            
            case 'editCustomer':
                if (!$id) {
                        abort(404, 'Employee ID is required');
                    }

                    $employee = User::where('id', $id)->first();
                    if (!$employee) {
                        abort(404, 'Employee not found');
                    }

                    if($employee->status == "success"){
                        abort(403, 'Customer Has Status Completed');
                    }

                    $data['branches'] = Company::where('status', 'active')->where('id', '!=', 1)->get();
                    $data['users'] = User::with(['clinic','patients'])->first();
                    $data['banks'] = LedgerMaster::where('group_code','GR002')->where('status','1')->get();
                    
                        return view('portal.opd.appointment', $data);
                    
                break;
            case "pdfSlipOpd":
                $data['patient'] = Patient::with(['doctors','patients'])->where('id',$id)->first();
                return view('portal.opd.slip', $data);
                break;
            case 'financialYear':
                // if (! auth()->user()->hasPermission('FinacialYear', 'read')) {
                //     abort(403);
                // }
                return view('portal.masters.FinancialYear.index');
            break;

            case 'creategroup':
                // if (! auth()->user()->hasPermission('GroupMaster', 'read')) {
                //     abort(403);
                // }

                // $data['groups'] = GroupMaster::orderBy('id', 'DESC')->get();
                // $lastNumber = GroupMaster::selectRaw("MAX(CAST(SUBSTRING(group_code, 3) AS UNSIGNED)) as max_no")->value('max_no');
                // $nextNumber = ($lastNumber ?? 0) + 1;
                // $next = 'GR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                // $data['groupCode'] = $next;
                return view('portal.masters.Group.index');
            break;

            case 'createledger':
                // if (! auth()->user()->hasPermission('LedgerMaster', 'read')) {
                //     abort(403);
                // }
                // ____________Not Create There Ledger in Ledger Master There Ledger Creation From Scheme Master
                $exits_group = array(
                    'LR001','LR002','LR003','LR004','LR005',
                    'LR006','LR007','LR008','LR009','LR010',
                    'LR011','LR012','LR013','LR014','LR015',
                    'LR016','LR017','LR018','LR019','LR020',
                    'LR021','LR022','LR023','LR024','LR025',
                    'LR026','LR027','LR028','LR029','LR030',
                    'LR031','LR032','LR033','LR034','LR035',
                    'LR036','LR037','LR038','LR039','LR040',
                    'LR041','LR042','LR043','LR044','LR045',
                    'LR046','LR047','LR048','LR049','LR050',
                    'LR051','LR052','LR053','LR054','LR055',
                    'LR056','LR057','LR058','LR059','LR060',
                    'LR061','LR062','LR063','LR064','LR065',
                );

                $groups = GroupMaster::where('status', '1')
                    ->whereNotIn('group_code', $exits_group)
                    ->orderByRaw("CAST(SUBSTRING(group_code, 3) AS UNSIGNED) ASC")
                    ->get();

                $data['groups'] = $groups;

                // $lastNumber = LedgerMaster::withTrashed()
                //     ->selectRaw("MAX(CAST(SUBSTRING(ledger_code, 3) AS UNSIGNED)) as max_no")
                //     ->value('max_no');

                // $nextNumber = ($lastNumber ?? 0) + 1;
                // $data['ledgerCode'] = 'LR' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                return view('portal.masters.Ledger.index', $data);
            break;
            case 'labdashbaord':
                return view('portal.lab.dashboard');
            break;
            case 'labCategory':
                return view('portal.lab.category.index');
            break;
            
        }
    }

    public function fetchData(Request $post, $type, $id = 0, $returntype = 'all')
    {
        $post['return']     = 'all';
        $post['returntype'] = $returntype;
        switch ($type) {
            case 'company':
                $post['table']      = '\App\Models\Company';
                $post['searchdata'] = ['company_name'];
                $post['select']     = ['id','company_name', 'reg_no', 'reg_date', 'phone_no', 'email_id', 'address', 'status', 'closed_date'];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
                break;
            case 'roles':
                $post['table']      = '\App\Models\Role';
                $post['searchdata'] = ['name'];
                $post['select']     = ['id','name', 'slug'];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
                break;
            case 'departmentStatement':
                $post['table']      = '\App\Models\Department';
                $post['searchdata'] = ['department'];
                $post['select']     = ['id','department','description','status'];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
                break;
            case 'emloyees':
                $post['table']      = '\App\Models\User';
                $post['searchdata'] = ['name'];
                $post['select']     = ['id','emp_code','name','mobile','email','email_verified_at','password','role_id','parent_id','clinic_id','status','address','gender','city','state','pincode','pancard','aadharcard','pancardpic','aadharcardpic','aadharcardbackpic','profile','signature','remark','resetpwd','account','bank','ifsc',];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
                break;
            case 'FinancialYearMaster':
                $post['table']      = '\App\Models\FinancialYear';
                $post['searchdata'] = ['fy_name'];
                $post['select']     = ['id','fy_name','start_date','end_date','audit_performed','status','created_at'];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
                break;
            case 'GroupMaster':
                $post['table']      = '\App\Models\GroupMaster';
                $post['searchdata'] = ['group_name'];
                $post['select']     = ['id','group_name','group_type','group_nature','can_change','status'];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
            break;
            case "LedgerMaster":
                $post['table']      = '\App\Models\LedgerMaster';
                $post['searchdata'] = ['ledger_name'];
                $post['select']     = ['id','ledger_name','opening_amount','ledger_type','can_change','status'];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
            break;
            case 'opdPatientsStatement':
                $post['table']      = '\App\Models\User';
                $post['searchdata'] = ['name'];
                $post['select']     = ['id','emp_code','name','mobile','email','email_verified_at','password','role_id','parent_id','clinic_id','status','address','age','gender','city','state','pincode','pancard','aadharcard','pancardpic','aadharcardpic','aadharcardbackpic','profile','signature','remark','resetpwd','account','bank','ifsc',];
                $post['order']      = ['id', 'desc'];
                $post['parentData'] = 'all';
                $post['with'] = 'patients';
            break;
            default:
                break;
        }

        $post['where'] = 0;
        $post['type']  = $type;

        try {
            $totalData = $this->getData($post, 'count');
        } catch (\Exception $e) {
            $totalData = 0;
        }

        if (
            (isset($post->status) && $post->status != '')
        ) {
            $post['where'] = 1;
        }

        try {
            $totalFiltered = $this->getData($post, 'count');
        } catch (\Exception $e) {
            $totalFiltered = 0;
        }

        try {
            $data = $this->getData($post, 'data');
        } catch (\Exception $e) {
            $data = [$e];
        }

        if ($post->return == 'all' || $returntype == 'all') {
            $json_data = [
                'draw'            => intval($post['draw']),
                'recordsTotal'    => intval($totalData),
                'recordsFiltered' => intval($totalFiltered),
                'data'            => $data,
            ];

            echo json_encode($json_data);
        } else {
            return response()->json($data);
        }
    }

    public function getData($post, $returntype)
    {
        $table = $post->table;
        $data  = $table::query();

        if (isset($post->with) && ! empty($post->with)) {
            $data->with($post->with);
        }

        if (Schema::hasColumn((new $table)->getTable(), 'deleted_at')) {
            $data->whereNull('deleted_at');
        }

        $data->orderBy($post->order[0], $post->order[1]);

        if ($post->parentData != 'all') {
            if (! is_array($post->whereIn)) {
                $data->whereIn($post->whereIn, $post->parentData);
            } else {
                $data->where(function ($query) use ($post) {
                    $query->where($post->whereIn[0], $post->parentData)
                        ->orWhere($post->whereIn[1], $post->parentData);
                });
            }
        }

        if (
            $post->type != 'roles' &&
            $post->type != 'permissions' &&
            $post->type != 'LedgerMaster' &&
            $post->type != 'company' &&
            $post->type != 'departmentStatement' &&
            $post->where != 1
        ) {
            if (! empty($post->fromdate)) {
                $data->whereDate('created_at', Carbon::createFromFormat('m-d-Y', $post->fromdate)->format('Y-m-d'));
            }

            if (! empty($post->todate)) {
                $data->whereDate('created_at', Carbon::createFromFormat('m-d-Y', $post->todate)->format('Y-m-d'));
            }
        }

        switch ($post->type) {
            // case 'company':
            //     $data->select(['id','company_name','email_id','created_at','status']);
            // break;
            // case 'roles':
            //     $data->select(['id','name','slug']);
            // break;
            // case 'departmentStatement':
            //     $data->select(['id','department','description','status']);
            // break;
            case 'emloyees':
                $data->select(['id','emp_code','name','mobile','email','email_verified_at','password','role_id','parent_id','clinic_id','status','address','gender','city','state','pincode','pancard','aadharcard','pancardpic','aadharcardpic','aadharcardbackpic','profile','signature','remark','resetpwd','account','bank','ifsc'])->whereNot('role_id','2');
            break;
            case 'FinancialYearMaster':
                $data->select('id','fy_name','start_date','end_date','audit_performed','status','created_at');
            break;
            case 'GroupMaster':
                $data->select('id','serialNo','group_name','group_type','group_nature','can_change','status','created_at','updated_at');
            break;
            case 'opdPatientsStatement':
                $data->where('role_id',2);
            break;
        }

        if ($post->where) {
            if (
                (isset($post->fromdate) && ! empty($post->fromdate))
                && (isset($post->todate) && ! empty($post->todate))
            ) {
                if ($post->fromdate == $post->todate) {
                    $data->whereDate('created_at', '=', Carbon::createFromFormat('m/d/Y', $post->fromdate)->format('Y-m-d'));
                } else {
                    $data->whereBetween('created_at', [Carbon::createFromFormat('m/d/Y', $post->fromdate)->format('Y-m-d'), Carbon::createFromFormat('m/d/Y', $post->todate)->addDay(1)->format('Y-m-d')]);
                }
            }



            if (isset($post->status) && $post->status != '' && $post->status != null) {

            }

        }

        if ($post->return == 'all' || $post->returntype == 'all') {
            if ($returntype == 'count') {
                return $data->count();
            } else {
                if ($post['length'] != -1) {
                    $data->skip($post['start'])->take($post['length']);
                }

                if ($post->select == 'all') {
                    return $data->get();
                } else {
                    return $data->select($post->select)->get();
                }
            }
        } else {
            if ($post->select == 'all') {
                return $data->first();
            } else {
                return $data->select($post->select)->first();
            }
        }
    }
}
