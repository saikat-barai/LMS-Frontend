<?php

use App\Enums\ClassStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('policy_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->enum('status', ClassStatus::values())->default(ClassStatus::Active->value);
            $table->timestamps();
        });

        $now = now();

        DB::table('policy_pages')->insert([
            [
                'slug' => 'terms-and-conditions',
                'title' => 'Terms & Conditions',
                'description' => '<h3>1. Enrollment &amp; Student Account</h3><p>By enrolling in any course or combo program on Zihad Academy, you confirm that your student profile details are accurate and that account access is strictly for personal academic use.</p><h3>2. Course Access &amp; Conduct</h3><p>All recorded lectures, live class links, smart notes, and model exam materials are proprietary to Zihad Academy. Redistribution, unauthorized sharing, or commercial use is prohibited.</p><h3>3. Fee Schedule &amp; Payments</h3><p>Students must clear applicable one-time package fees or monthly recurring tuition installments according to the published academic calendar.</p>',
                'status' => ClassStatus::Active->value,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'refund-policy',
                'title' => 'Refund Policy',
                'description' => '<h3>1. Eligibility for Refund</h3><p>Refund requests may be submitted within 7 calendar days of course payment if a technical enrollment issue prevents access or if a duplicate payment occurred.</p><h3>2. Non-Refundable Cases</h3><p>Once live classes, downloadable smart notes, or monthly recurring sessions have been accessed for an enrolled cycle, fees for that cycle are generally non-refundable.</p><h3>3. Refund Processing</h3><p>Approved refunds are processed to the original payment method or academy ledger within 5 to 7 business days after verification by the Zihad Academy accounts team.</p>',
                'status' => ClassStatus::Active->value,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policy_pages');
    }
};
