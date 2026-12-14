<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('service_appliances')) {
            Schema::create('service_appliances', function (Blueprint $table) {
                $table->id();
                $table->string('name', 191);
                $table->string('icon', 50)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('service_issues')) {
            Schema::create('service_issues', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('service_appliance_id')->index();
                $table->string('issue_name', 255);
                $table->decimal('price', 10, 2)->default(199.00);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('service_appliances')->count() === 0) {
            $seed = [
                ['name' => 'Air Conditioner (Split / Window)', 'icon' => '❄️', 'issues' => [
                    ['Gas Leakage & Low Cooling Inspection', 1499],
                    ['Deep Foam Jet Cleaning & Master Service', 699],
                    ['Water Leakage from Indoor Unit', 449],
                    ['PCB Repair & Circuit Diagnosis', 1850],
                    ['Compressor Starting Failure / Capacitor Replacement', 950],
                    ['Fan Motor Vibration & Abnormal Noise', 750],
                ]],
                ['name' => 'Refrigerator / Fridge', 'icon' => '🧊', 'issues' => [
                    ['Not Cooling Properly / Freezer Warm', 1299],
                    ['Water Leaking Inside / Drain Line Clogged', 499],
                    ['Gas Charging / Inverter Compressor Diagnostic', 1750],
                    ['Excess Frost Build-up / Defrost Timer Fault', 850],
                    ['Thermostat Sensor Replacement', 650],
                    ['Door Magnetic Gasket Seal Loose / Torn', 399],
                ]],
                ['name' => 'Washing Machine', 'icon' => '🧺', 'issues' => [
                    ['Drum Not Spinning / Belt Slip Replacement', 899],
                    ['Water Drainage Error / Drain Pump Jammed', 650],
                    ['Heavy Machine Vibration & Shaking during Spin', 799],
                    ['Water Inlet Valve Issue / Continuous Filling', 550],
                    ['Motherboard PCB Error / Cycle Freeze', 1650],
                    ['Door Lock Switch / Child Lock Stuck', 499],
                ]],
                ['name' => 'Television (Smart TV / LED)', 'icon' => '📺', 'issues' => [
                    ['Sound Working but No Display / Backlight Strip Repair', 1350],
                    ['Vertical / Horizontal Color Lines on Screen', 1950],
                    ['Power Dead / Motherboard Power Surge Rectification', 1450],
                    ['HDMI / Wi-Fi Connectivity & Signal Failure', 599],
                    ['Speaker Distortion / Crackling Audio', 699],
                    ['Remote Sensor / Firmware Boot Loop', 499],
                ]],
                ['name' => 'Microwave Oven', 'icon' => '🍲', 'issues' => [
                    ['Turntable Spinning but Food Not Heating (Magnetron Fault)', 1150],
                    ['Sparks Inside Cavity / Mica Sheet Burn', 399],
                    ['Touch Keypad Membrane Not Responding', 750],
                    ['Glass Turntable Roller Ring / Motor Jam', 450],
                    ['Dead Display / High Voltage Fuse Blown', 600],
                    ['Door Interlock Safety Micro-Switch Failure', 520],
                ]],
                ['name' => 'Water Purifier (RO / UV)', 'icon' => '💧', 'issues' => [
                    ['Low Water Flow / RO Membrane Choked', 1200],
                    ['High TDS Output / Bad Water Taste', 850],
                    ['Continuous Water Dripping & Body Leakage', 450],
                    ['Booster Pump Failure / Insufficient Pressure', 1399],
                    ['UV Lamp / SMPS Power Adapter Dead', 650],
                    ['Filter Cartridges Annual Full Overhaul', 999],
                ]],
                ['name' => 'Kitchen Chimney', 'icon' => '💨', 'issues' => [
                    ['Motor Humming but Zero Smoke Suction', 850],
                    ['Heavy Grease Saturation / Deep Chemical Degreasing', 999],
                    ['Blower Impeller Stuck / Rattling Sound', 720],
                    ['Touch Sensor / Multi-Speed Switch Defect', 690],
                    ['Auto-Clean Thermal Element Heating Failure', 890],
                    ['Exhaust Duct Pipe Damage / Backflow', 480],
                ]],
            ];

            foreach ($seed as $idx => $app) {
                $appId = DB::table('service_appliances')->insertGetId([
                    'name' => $app['name'],
                    'icon' => $app['icon'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                foreach ($app['issues'] as [$issueName, $price]) {
                    DB::table('service_issues')->insert([
                        'service_appliance_id' => $appId,
                        'issue_name' => $issueName,
                        'price' => $price,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_issues');
        Schema::dropIfExists('service_appliances');
    }
};
