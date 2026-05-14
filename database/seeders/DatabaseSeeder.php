<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\Income;
use App\Models\Expense;
use App\Models\BikeSale;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Employees
        $emp1 = Employee::create(['name' => 'Kamal Perera', 'daily_salary' => 1500]);
        $emp2 = Employee::create(['name' => 'Sunil Silva', 'daily_salary' => 1200]);

        // Incomes
        Income::create(['title' => 'Service - Pulsar 150', 'amount' => 2500, 'date' => now(), 'category' => 'Service Income']);
        Income::create(['title' => 'Finance Commission', 'amount' => 15000, 'date' => now(), 'category' => 'Finance Income']);

        // Expenses
        Expense::create(['title' => 'Shop Rent May', 'amount' => 35000, 'date' => now(), 'category' => 'Business Expenses', 'sub_category' => 'Rent']);
        Expense::create(['title' => 'Electricity Bill', 'amount' => 5200, 'date' => now(), 'category' => 'Utility Bills', 'sub_category' => 'Electricity Bill']);

        // Bike Sales
        BikeSale::create([
            'bike_name' => 'Honda Hornet 160R',
            'model' => '2019',
            'number_plate' => 'CP-BBA-4455',
            'purchase_price' => 450000,
            'parts_cost' => 15000,
            'status' => 'Available'
        ]);
    }
}
