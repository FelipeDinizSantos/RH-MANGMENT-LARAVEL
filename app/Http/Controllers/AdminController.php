<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function home() 
    {
        Auth::user()->can('admin') ?: abort(403, 'Você não tem permissão para acessar está página!');

        $data = [];

        $data['qtd_colaborators'] = User::count();
        $data['qtd_deleted_colaborators'] = User::onlyTrashed()->count();

        $data['total_salary'] = User::with('details')
            ->get()
            ->sum(function (User $colaborator) {
                return $colaborator->details->salary;
            });

        $data['total_salary'] = 'R$ ' . number_format($data['total_salary'], 2, '.', ',');

        $data['qtd_colaborators_per_department'] = User::with('department')
            ->get()
            ->groupBy('department_id')
            ->map(function ($department) {
                return [
                    'department' => $department->first()->department->name ?? '-',
                    'total' => $department->count()
                ];
            });

        $data['total_salary_per_department'] = User::with('department', 'details')
            ->get()
            ->groupBy('department_id')
            ->map(function ($department) {
                return [
                    'department' => $department->first()->department->name ?? '-',
                    'total' => $department->sum(function ($colaborator) {
                        return $colaborator->details->salary;
                    })
                ];
            });

        $data['total_salary_per_department'] = $data['total_salary_per_department']->map(function ($department) {
            return [
                'department' => $department['department'],
                'total' => 'R$ ' . number_format($department['total'], 2, '.')
            ];
        });

        return view('home')->with('data', $data);
    }
}
