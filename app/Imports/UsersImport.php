<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class UsersImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2;
    }
    
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if($row[0] != null) {
            return new User([
                'fname'             => $row[0],
                'mname'             => $row[1],
                'lname'             => $row[2],
                'email'             => $row[3],
                'year_graduated'    => $row[4],
                'imported'          => true,
                'status'            => 'Active',
                'role'              => 'Student',
                'campus_id'         => auth()->user()->campus_id
            ]);
        }
    }
}
