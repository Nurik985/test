<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::create('link_clicks', function (Blueprint $table) {
			$table->id();
			$table->foreignId('short_link_id')->constrained('short_links')->cascadeOnDelete();
			$table->string('ip_address', 45)->nullable();
			$table->text('user_agent')->nullable();
			$table->text('referer')->nullable();
			$table->timestamp('clicked_at')->useCurrent();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('link_clicks');
	}
};
