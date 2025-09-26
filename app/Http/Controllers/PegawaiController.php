<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {
        // Data dasar pegawai
        $employee_name = "MIRNA";
        $birth_date    = Carbon::create(2006, 2, 12); // tanggal lahir
        $position      = "Software Engineer";
        $skills        = ["Laravel", "PHP", "JavaScript", "MySQL", "Bootstrap", "Tailwind"];
        $join_date     = Carbon::create(2022, 3, 1); // mulai kerja
        $salary        = 800000; // gaji bulanan (Rp)

        // Hitung usia
        $age = $birth_date->age;

        // Hitung lama bekerja dalam hari
        $working_duration = $join_date->diffInDays(Carbon::now());

        // Pesan status pegawai
        $status_message = $working_duration < 730
            ? "Masih pegawai baru, tingkatkan pengalaman kerja!"
            : "Sudah senior, jadilah teladan bagi rekan kerja!";

        // Data career goal
        $career_goal = "Menjadi CEO di perusahaan teknologi besar.";

        // Kirim data ke view
        $data = [
            "employee_name"    => $employee_name,
            "age"              => $age,
            "position"         => $position,
            "skills"           => $skills,
            "join_date"        => $join_date->format('Y-m-d'),
            "working_duration" => $working_duration,
            "salary"           => "$ " . number_format($salary, 0, ',', '.'),
            "status_message"   => $status_message,
            "career_goal"      => $career_goal
        ];

        return view("pegawai", $data);
    }
}
