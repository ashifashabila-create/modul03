<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        return "
        <div style='font-family: \"Segoe UI\", Tahoma, Geneva, Verdana, sans-serif; padding: 40px; border: none; border-radius: 30px; max-width: 450px; margin: 50px auto; box-shadow: 0 10px 30px rgba(255, 182, 193, 0.4); background: #fff5f7; border: 4px solid #ffb6c1;'>
            <div style='text-align: center; margin-bottom: 20px;'>
                <h2 style='color: #ff69b4; margin: 0; font-size: 26px;'>✨ Data Dosen ✨</h2>
                <p style='color: #ffb6c1; font-size: 14px;'>🎀 Sweet Academic System 🎀</p>
            </div>
            
            <div style='background: #ffffff; padding: 25px; border-radius: 20px; border: 2px dashed #ffc0cb;'>
                <div style='margin-bottom: 15px;'>
                    <span style='background: #ffecf2; color: #ff69b4; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: bold;'>NAMA DOSEN</span>
                    <p style='color: #d02090; font-size: 20px; margin: 8px 0; font-weight: bold;'>Ashifa Shabila</p>
                </div>

                <div style='margin-bottom: 15px;'>
                    <span style='background: #ffecf2; color: #ff69b4; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: bold;'>NIM</span>
                    <p style='color: #d02090; font-size: 18px; margin: 8px 0;'>09020282428047</p>
                </div>

                <div style='margin-bottom: 5px;'>
                    <span style='background: #ffecf2; color: #ff69b4; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: bold;'>MATA KULIAH</span>
                    <p style='color: #d02090; font-size: 18px; margin: 8px 0;'>Praktikum Pemrograman Web</p>
                </div>
            </div>

            <div style='text-align: center; margin-top: 25px; font-size: 12px; color: #ffb6c1;'>
                💖 Made with Laravel & Love 💖
            </div>
        </div>
        ";
    }
}