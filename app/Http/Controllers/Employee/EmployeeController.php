<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\DealerLocation;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Segment;
use App\Models\SubSegment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{

    public function index()
    {
        $employees = Employee::All();
        return view('employee.index', compact('employees'));
    }

    public function create()
    {

        $dealer_locations = DealerLocation::where('status', 'active')->get();
        $departments      = Department::where('status', 'active')->get();
        $designations     = Designation::where('status', 'active')->get();
        $segments         = Segment::where('status', 'active')->get();
        $users            = User::where('id', '!=', 1)->get();
        $roles            = Role::where('id', '!=', 1)->get();

        return view('employee.create', compact('users', 'dealer_locations', 'departments', 'designations', 'segments', 'roles'));

    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'emp_code'             => 'required|string|max:50|unique:employees,emp_code',
            'mile_id'              => 'required|string|max:50',
            'employee_name'        => 'required|string|max:255',
            'designation_id'       => 'required|exists:designations,id',
            'date_of_joining'      => 'required|date',
            'mobile_number'        => 'required|digits:10',
            'email'                => 'required|email|unique:employees,email',
            'reporting_to'         => 'required|array',
            'reporting_to.*'       => 'exists:users,id',

            'dealer_location_id'   => 'required|array',
            'dealer_location_id.*' => 'exists:dealer_locations,id',

            'department_id'        => 'required|exists:departments,id',
            'segment_id'           => 'required|exists:segments,id',

            'subsegment_id'        => 'required|array',
            'subsegment_id.*'      => 'exists:sub_segments,id',

            'employee_status'      => 'required|in:active,inactive',

            'password'             => 'nullable|min:8',
            'role_id'              => 'nullable|exists:roles,id',
        ]);

        $employee = Employee::create([
            'emp_code'           => $request->emp_code,
            'mile_id'            => $request->mile_id,
            'employee_name'      => $request->employee_name,
            'designation_id'     => $request->designation_id,
            'date_of_joining'    => $request->date_of_joining,
            'mobile_number'      => $request->mobile_number,
            'email'              => $request->email,
            'reporting_to'       => $request->reporting_to,

            'dealer_location_id' => $request->dealer_location_id,
            'department_id'      => $request->department_id,
            'segment_id'         => $request->segment_id,
            'subsegment_id'      => $request->subsegment_id,

            'employee_status'    => $request->employee_status,
            'role_id'            => $request->role_id,
        ]);

        if ($request->is_user === 'yes') {

            $user = User::create([
                'name'     => $request->employee_name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // role assign (spatie)
            if ($request->role_id) {
                $user->roles()->sync([$request->role_id]);
            }

            // link user to employee
            $employee->update([
                'user_id' => $user->id,
                'is_user' => $request->is_user,
            ]);

        }

        return redirect()
            ->route('employee.index')
            ->with('success', 'Employee created successfully');
    }

    public function edit(Employee $employee)
    {
        $dealer_locations = DealerLocation::where('status', 'active')->get();
        $departments      = Department::where('status', 'active')->get();
        $designations     = Designation::where('status', 'active')->get();
        $segments         = Segment::where('status', 'active')->get();
        $users            = User::where('id', '!=', 1)->get();
        $roles            = Role::where('id', '!=', 1)->get();

        return view('employee.edit', compact('employee', 'users', 'dealer_locations', 'departments', 'designations', 'segments', 'roles'));
    }

    public function getBySegment($segmentId)
    {
        $subsegments = SubSegment::where('segment_id', $segmentId)
            ->where('status', 'active')
            ->get();

        return response()->json($subsegments);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'emp_code'             => 'required|string|max:50|unique:employees,emp_code,' . $employee->id,
            'mile_id'              => 'required|string|max:50',
            'employee_name'        => 'required|string|max:255',
            'designation_id'       => 'required|exists:designations,id',
            'date_of_joining'      => 'required|date',
            'mobile_number'        => 'required|digits:10',
            'email'                => 'required|email|unique:employees,email,' . $employee->id,

            'reporting_to'         => 'required|array',
            'reporting_to.*'       => 'exists:users,id',

            'dealer_location_id'   => 'required|array',
            'dealer_location_id.*' => 'exists:dealer_locations,id',

            'department_id'        => 'required|exists:departments,id',
            'segment_id'           => 'required|exists:segments,id',

            'subsegment_id'        => 'required|array',
            'subsegment_id.*'      => 'exists:sub_segments,id',

            'employee_status'      => 'required|in:active,inactive',
            'role_id'              => 'nullable|exists:roles,id',
        ]);

        $employee->update([
            'emp_code'           => $request->emp_code,
            'mile_id'            => $request->mile_id,
            'employee_name'      => $request->employee_name,
            'designation_id'     => $request->designation_id,
            'date_of_joining'    => $request->date_of_joining,
            'mobile_number'      => $request->mobile_number,
            'email'              => $request->email,
            'reporting_to'       => $request->reporting_to,
            'dealer_location_id' => $request->dealer_location_id,
            'department_id'      => $request->department_id,
            'segment_id'         => $request->segment_id,
            'subsegment_id'      => $request->subsegment_id,
            'employee_status'    => $request->employee_status,
        ]);

        if ($request->is_left === 'yes') {
            $employee->update([
                'is_left'   => $request->is_left,
                'left_date' => $request->left_date,
            ]);
        }

        if ($employee->user_id) {
            $user = User::find($employee->user_id);
        }

        if ($request->is_user === 'yes' && $employee->user_id) {
            if ($request->filled('role_id')) {
                $currentRole = $user->roles->first()?->id;

                if ((int) $currentRole !== (int) $request->role_id) {
                    $user->syncRoles([$request->role_id]);
                    $employee->update([
                        'role_id' => $request->role_id,
                    ]);
                }
            }

            if ($request->filled('password')) {
                if (! Hash::check($request->password, $user->password)) {

                    $user->update([
                        'password' => Hash::make($request->password),
                    ]);
                }
            }
        }

        if ($user) { 
            $user->update([
                'name'  => $request->employee_name,
                'email' => $request->email,
            ]);
        }

        return redirect()
            ->route('employee.index')
            ->with('success', 'Employee updated successfully');
    }

}
