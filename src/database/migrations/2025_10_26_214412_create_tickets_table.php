<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id(); // BIGINT PK
            $table->string('title'); // VARCHAR(255) NOT NULL
            $table->text('description')->nullable(); // TEXT NULL
            $table->enum('status', ['todo','doing','done'])->default('todo');
            $table->enum('priority',['low','medium','high'])->default('medium'); //ticketの優先度
            $table->date('due_date')->nullable(); //DATE NULL　ticketの締切日を保存
            
            // 起票者が消えたらこのチケットも削除（履歴としての価値が薄い想定）
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); //作成者
            // 担当者・プロジェクトは“外れる”ことがあるので null に落とす
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete(); //担当者
            //$table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete(); //プロジェクト
            $table->timestamps(); // created_at / update_at
            $table->softDeletes();

            // よく引く列にインデックス
            $table->index(['status', 'priority']);
            $table->index('due_date');
            //$table->index('project_id');
            $table->index('assignee_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
