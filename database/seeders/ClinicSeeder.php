<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\IllCategory;
use App\Models\IllInvoice;
use App\Models\IllType;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicineInvoice;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Room;
use App\Models\RoomInvoice;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class ClinicSeeder extends Seeder
{
    /**
     * Seed realistic test data for the clinic system.
     * Order matters: parent/lookup tables first, then records that
     * reference them (doctors -> departments, rooms -> room types, etc).
     */
    public function run(): void
    {
        // --- Lookup / category tables ---
        $departments = Department::factory(6)->create();
        $roomTypes = collect([
            ['name' => 'AC', 'description' => 'Air-conditioned private room.'],
            ['name' => 'Fan', 'description' => 'Standard room with fan cooling.'],
            ['name' => 'Normal', 'description' => 'Standard shared ward room.'],
            ['name' => 'VIP', 'description' => 'Premium private suite with extra amenities.'],
            ['name' => 'Emergency', 'description' => 'Emergency room for urgent and critical cases.'],
        ])->map(fn ($type) => RoomType::create($type));
        $medicineCategories = MedicineCategory::factory(6)->create();
        $illCategories = IllCategory::factory(5)->create();

        // --- Records that belong to a category ---
        $doctors = Doctor::factory(12)
            ->recycle($departments)
            ->create();

        $rooms = Room::factory(15)
            ->recycle($roomTypes)
            ->create();

        $medicines = Medicine::factory(20)
            ->recycle($medicineCategories)
            ->create();

        $lowStockMedicines = Medicine::factory(5)
            ->recycle($medicineCategories)
            ->lowStock()
            ->create();

        $medicines = $medicines->concat($lowStockMedicines);

        $illTypes = IllType::factory(15)
            ->recycle($illCategories)
            ->create();

        // --- Patients ---
        $patients = Patient::factory(30)->create();

        // --- Appointments ---
        Appointment::factory(40)
            ->recycle($patients)
            ->recycle($doctors)
            ->create();

        // --- Ill invoices (1-3 line items each, total computed from lines) ---
        $patients->each(function (Patient $patient) use ($illTypes) {
            // Not every patient has every kind of invoice, so roll dice
            if (fake()->boolean(60)) {
                $invoice = IllInvoice::factory()->create(['patient_id' => $patient->id]);

                $lineCount = fake()->numberBetween(1, 3);
                $total = 0;

                for ($i = 0; $i < $lineCount; $i++) {
                    $illType = $illTypes->random();
                    $invoice->details()->create([
                        'ill_type_id' => $illType->id,
                        'price_usd' => $illType->price_usd,
                    ]);
                    $total += $illType->price_usd;
                }

                $invoice->update([
                    'total_usd' => $total,
                    'status' => fake()->boolean(70) ? 'paid' : 'pending',
                ]);
            }
        });

        // --- Medicine invoices (1-4 line items each, total computed from lines) ---
        $patients->each(function (Patient $patient) use ($medicines) {
            if (fake()->boolean(60)) {
                $invoice = MedicineInvoice::factory()->create(['patient_id' => $patient->id]);

                $lineCount = fake()->numberBetween(1, 4);
                $total = 0;

                for ($i = 0; $i < $lineCount; $i++) {
                    $medicine = $medicines->random();
                    $qty = fake()->numberBetween(1, 5);
                    $amount = round($qty * $medicine->price_usd, 2);

                    $invoice->details()->create([
                        'medicine_id' => $medicine->id,
                        'qty' => $qty,
                        'price_usd' => $medicine->price_usd,
                        'amount_usd' => $amount,
                    ]);
                    $total += $amount;
                }

                $invoice->update([
                    'total_usd' => $total,
                    'status' => fake()->boolean(70) ? 'paid' : 'pending',
                ]);
            }
        });

        // --- Room invoices (total computed from the room's daily rate) ---
        $patients->each(function (Patient $patient) use ($rooms) {
            if (fake()->boolean(30)) {
                $room = $rooms->random();
                $numDays = fake()->numberBetween(1, 14);
                $isOngoing = fake()->boolean(25) && $room->status === 'available';

                RoomInvoice::factory()->create([
                    'patient_id' => $patient->id,
                    'room_id' => $room->id,
                    'end_date' => $isOngoing ? null : now()->subDays(fake()->numberBetween(1, 30)),
                    'num_days' => $numDays,
                    'total_usd' => round($room->price_per_day_usd * $numDays, 2),
                    'status' => $isOngoing ? 'pending' : (fake()->boolean(70) ? 'paid' : 'pending'),
                ]);

                if ($isOngoing) {
                    $room->update(['status' => 'occupied', 'current_patient_id' => $patient->id]);
                }
            }
        });
    }
}
