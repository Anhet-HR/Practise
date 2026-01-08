<?php
namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Employee extends Model
    {
        use HasFactory;

        protected $fillable = [
            'emp_code',
            'mile_id',
            'employee_name',
            'designation_id',
            'department_id',
            'segment_id',
            'dealer_location_id',
            'subsegment_id',
            'mobile_number',
            'email',
            'date_of_joining',
            'employee_status',
            'left_date',
            'reporting_to',
            'user_id',
            'is_user',
            'is_left',
            'role_id'
        ];

        
        protected $casts = [
            'dealer_location_id' => 'array',
            'subsegment_id'      => 'array',
            'reporting_to'      => 'array',
            'date_of_joining'    => 'date',
            'left_date'          => 'date',
        ];

        public function designation()
        {
            return $this->belongsTo(Designation::class);
        }

        public function department()
        {
            return $this->belongsTo(Department::class);
        }

        public function segment()
        {
            return $this->belongsTo(Segment::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
