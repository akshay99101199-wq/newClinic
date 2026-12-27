<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int|null $userId
 * @property string|null $ipAddress
 * @property string|null $userAgent
 * @property string|null $geoLocation
 * @property string|null $url
 * @property string|null $parameters
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereGeoLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereParameters($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activitylog whereUserId($value)
 */
	class Activitylog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $module_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $users
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AssignPerimission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AssignPerimission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AssignPerimission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AssignPerimission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AssignPerimission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AssignPerimission whereModuleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AssignPerimission whereUpdatedAt($value)
 */
	class AssignPerimission extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $state_id
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $employees
 * @property-read int|null $employees_count
 * @property-read \App\Models\State|null $states
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereStateId($value)
 */
	class City extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $company_name
 * @property string $reg_no
 * @property string $reg_date
 * @property string $phone_no
 * @property string $email_id
 * @property string $address
 * @property string|null $pan_no
 * @property string|null $gst_no
 * @property string|null $logo
 * @property string|null $closed_date
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereClosedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereEmailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereGstNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company wherePanNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company wherePhoneNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereRegDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereRegNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereUpdatedAt($value)
 */
	class Company extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $sortname
 * @property string $name
 * @property int $phonecode
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $employees
 * @property-read int|null $employees_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\State> $states
 * @property-read int|null $states_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country wherePhonecode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereSortname($value)
 */
	class Country extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $department
 * @property string $description
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department whereDepartment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Department whereUpdatedAt($value)
 */
	class Department extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $fy_name
 * @property string $start_date
 * @property string $end_date
 * @property string $audit_performed
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereAuditPerformed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereFyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FinancialYear whereUpdatedAt($value)
 */
	class FinancialYear extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $txn_Date
 * @property string $serialNo
 * @property string $voucher_no
 * @property string $vou_id
 * @property string|null $member_type
 * @property string|null $membership_no
 * @property string|null $account_no
 * @property string|null $account_name
 * @property string $group_code
 * @property string $legder_code
 * @property string $reference_id
 * @property string|null $form_name
 * @property string $transcaion_type
 * @property int|null $dr_amount
 * @property int|null $cr_amount
 * @property string $txnType
 * @property string|null $narration
 * @property string|null $vouchar
 * @property string|null $status
 * @property int|null $fyear_Id
 * @property int|null $created_Id
 * @property int|null $updated_Id
 * @property int|null $approved_Id
 * @property int|null $branch_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\GroupMaster|null $groups
 * @property-read \App\Models\LedgerMaster|null $ledgers
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereAccountName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereAccountNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereApprovedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereCrAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereCreatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereDrAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereFormName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereFyearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereGroupCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereLegderCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereMemberType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereMembershipNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereNarration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereSerialNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereTranscaionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereTxnDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereTxnType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereUpdatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereVouId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereVouchar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger whereVoucherNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalLedger withoutTrashed()
 */
	class GerenalLedger extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GerenalSetting whereValue($value)
 */
	class GerenalSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $serialNo
 * @property string $group_name
 * @property string $group_code
 * @property string $group_type
 * @property string $group_nature
 * @property string $can_change
 * @property string $status
 * @property int|null $updateBy
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereCanChange($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereGroupCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereGroupName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereGroupNature($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereGroupType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereSerialNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereUpdateBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GroupMaster whereUpdatedAt($value)
 */
	class GroupMaster extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $admission_no
 * @property int $patient_id
 * @property int|null $doctor_id
 * @property int|null $branch_id
 * @property string $admission_date
 * @property string|null $discharge_date
 * @property string $status
 * @property string|null $admission_note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Patient|null $patient
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereAdmissionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereAdmissionNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereAdmissionNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereDischargeDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereDoctorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDAdmission withoutTrashed()
 */
	class IPDAdmission extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $patient_code
 * @property string $name
 * @property string|null $gender
 * @property string|null $date_of_birth
 * @property int|null $age
 * @property string|null $blood_group
 * @property string $mobile
 * @property string|null $alternate_mobile
 * @property string|null $email
 * @property string|null $address
 * @property string|null $city
 * @property string|null $state
 * @property string|null $pincode
 * @property string|null $emergency_contact_name
 * @property string|null $emergency_contact_mobile
 * @property string|null $emergency_contact_relation
 * @property int|null $branch_id
 * @property string|null $medical_history
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\IPDAdmission> $admissions
 * @property-read int|null $admissions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereAge($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereAlternateMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereBloodGroup($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereEmergencyContactMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereEmergencyContactName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereEmergencyContactRelation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereMedicalHistory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient wherePatientCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient wherePincode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IPDPatient withoutTrashed()
 */
	class IPDPatient extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LabTest> $tests
 * @property-read int|null $tests_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabCategory onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabCategory withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabCategory withoutTrashed()
 */
	class LabCategory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LabOrderItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\Patient|null $patient
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrder onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrder withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrder withoutTrashed()
 */
	class LabOrder extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $collector
 * @property-read \App\Models\LabOrder|null $order
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LabResult> $results
 * @property-read int|null $results_count
 * @property-read \App\Models\LabTest|null $test
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrderItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrderItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrderItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrderItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrderItem withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabOrderItem withoutTrashed()
 */
	class LabOrderItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $enteredBy
 * @property-read \App\Models\LabOrderItem|null $orderItem
 * @property-read \App\Models\LabTestParameter|null $parameter
 * @property-read \App\Models\User|null $verifiedBy
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabResult newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabResult newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabResult onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabResult query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabResult withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabResult withoutTrashed()
 */
	class LabResult extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\LabCategory|null $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, LabTest> $packageTests
 * @property-read int|null $package_tests_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LabTestParameter> $parameters
 * @property-read int|null $parameters_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTest onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTest withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTest withoutTrashed()
 */
	class LabTest extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\LabTest|null $test
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTestParameter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTestParameter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTestParameter onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTestParameter query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTestParameter withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LabTestParameter withoutTrashed()
 */
	class LabTestParameter extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $serialNo
 * @property string $group_code
 * @property string $ledger_code
 * @property string $ledger_name
 * @property int|null $reference_id
 * @property int|null $group_id
 * @property string|null $rd_sch_id
 * @property string $form_name
 * @property float $opening_amount
 * @property string $ledger_type
 * @property string $status
 * @property string $can_change
 * @property string|null $created_id
 * @property string|null $updated_id
 * @property string|null $approved_id
 * @property string|null $deleted_id
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereApprovedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereCanChange($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereCreatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereDeletedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereFormName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereGroupCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereLedgerCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereLedgerName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereLedgerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereOpeningAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereRdSchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereSerialNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LedgerMaster whereUpdatedId($value)
 */
	class LedgerMaster extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $uhid
 * @property string|null $token_id
 * @property string|null $txnNo
 * @property string $appointment_date
 * @property int $patient_id
 * @property int $doctor_id
 * @property int|null $branch_id
 * @property string|null $medical_history
 * @property string|null $old_diseases
 * @property string $status
 * @property string|null $notes
 * @property string $type
 * @property int $visit_count
 * @property numeric $fees
 * @property numeric $gst_percentage
 * @property numeric $gst_amount
 * @property numeric $total_amount
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $doctors
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\IPDAdmission> $ipdAdmissions
 * @property-read int|null $ipd_admissions_count
 * @property-read \App\Models\User|null $patients
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereAppointmentDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereDoctorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereFees($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereGstAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereGstPercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereMedicalHistory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereOldDiseases($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereTokenId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereTxnNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereUhid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereVisitCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient withoutTrashed()
 */
	class Patient extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $country_id
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\City> $city
 * @property-read int|null $city_count
 * @property-read \App\Models\Country|null $country
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $employees
 * @property-read int|null $employees_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State whereName($value)
 */
	class State extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $clinic_id
 * @property string $category_name
 * @property string $category_code
 * @property string|null $description
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereCategoryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereCategoryName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereClinicId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestCategory whereUpdatedAt($value)
 */
	class TestCategory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $emp_code
 * @property string $name
 * @property string|null $last_name
 * @property string|null $father_name
 * @property string|null $date_of_birth
 * @property string|null $branchId
 * @property string|null $joining_date
 * @property string|null $age
 * @property string|null $department
 * @property string|null $blood_group
 * @property string|null $about
 * @property string|null $country
 * @property string|null $eng_first
 * @property string|null $relation
 * @property string|null $relation_first
 * @property string|null $relation_first_name
 * @property string|null $emg_scnd_number
 * @property string|null $emg_scd_relation
 * @property string|null $emg_scnd_name
 * @property string|null $branch
 * @property string|null $mobile
 * @property string|null $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $password
 * @property int|null $role_id
 * @property int|null $parent_id
 * @property int|null $clinic_id
 * @property string|null $status
 * @property string|null $address
 * @property string|null $gender
 * @property string|null $city
 * @property string|null $state
 * @property string|null $pincode
 * @property string|null $pancard
 * @property string|null $aadharcard
 * @property string|null $pancardpic
 * @property string|null $aadharcardpic
 * @property string|null $aadharcardbackpic
 * @property string|null $profile
 * @property string|null $signature
 * @property string|null $remark
 * @property string|null $resetpwd
 * @property string|null $account
 * @property string|null $bank
 * @property string|null $ifsc
 * @property string|null $passwordold
 * @property string|null $otpdate
 * @property int|null $otpresend
 * @property string|null $otpverify
 * @property \Illuminate\Support\Carbon|null $otp_expire
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company|null $clinic
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User> $doctors
 * @property-read int|null $doctors_count
 * @property-read mixed $clinicname
 * @property-read mixed $rolename
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient> $patients
 * @property-read int|null $patients_count
 * @property-read \App\Models\Role|null $role
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAadharcard($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAadharcardbackpic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAadharcardpic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAbout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAccount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAge($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBloodGroup($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBranch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereClinicId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDepartment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmgScdRelation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmgScndName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmgScndNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmpCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEngFirst($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFatherName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIfsc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereJoiningDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOtpExpire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOtpdate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOtpresend($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOtpverify($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePancard($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePancardpic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePasswordold($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePincode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereProfile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRelation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRelationFirst($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRelationFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRemark($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereResetpwd($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereSignature($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTrashed()
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $role_Id
 * @property int $user_id
 * @property int $assign_perimission_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AssignPerimission> $permissions
 * @property-read int|null $permissions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereAssignPerimissionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereUserId($value)
 */
	class UserPermission extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermissionDetail whereUpdatedAt($value)
 */
	class UserPermissionDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $vouchar_no
 * @property string|null $txnNo
 * @property string|null $txn_date
 * @property string|null $debit_amt
 * @property string|null $credit_amt
 * @property string|null $narration
 * @property string|null $branchId
 * @property string|null $fyear_Id
 * @property string|null $created_Id
 * @property string|null $updated_Id
 * @property string|null $approved_Id
 * @property string|null $branch_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereApprovedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereCreatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereCreditAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereDebitAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereFyearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereNarration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereTxnDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereTxnNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereUpdatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher whereVoucharNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Voucher withoutTrashed()
 */
	class Voucher extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $vouchar_no
 * @property string|null $txnNo
 * @property string|null $vou_Id
 * @property string|null $group_code
 * @property string|null $ledger_code
 * @property string|null $txn_type
 * @property string|null $debit_amt
 * @property string|null $credit_amt
 * @property string|null $fyear_Id
 * @property string|null $created_Id
 * @property string|null $updated_Id
 * @property string|null $approved_Id
 * @property string|null $branch_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereApprovedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereCreatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereCreditAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereDebitAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereFyearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereGroupCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereLedgerCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereTxnNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereTxnType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereUpdatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereVouId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail whereVoucharNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherDetail withoutTrashed()
 */
	class VoucherDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $txnNo
 * @property string|null $vNo
 * @property string|null $txn_date
 * @property string|null $txnType Cash|Bank|Transfer
 * @property string|null $module RD|FD|Saving|Sahre|DDS|Loan
 * @property string|null $type Deposit|Withdraw|Transfer
 * @property string|null $narration
 * @property string|null $fyear_id
 * @property string|null $branch_id
 * @property string|null $created_id
 * @property string|null $updated_id
 * @property string|null $approved_id
 * @property string|null $deleted_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VoucherDetail> $voucherDetails
 * @property-read int|null $voucher_details_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereApprovedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereCreatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereDeletedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereFyearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereModule($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereNarration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereTxnDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereTxnNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereTxnType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereUpdatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo whereVNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VoucherNo withoutTrashed()
 */
	class VoucherNo extends \Eloquent {}
}

