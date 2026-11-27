<?php

namespace Tests\Feature;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TaskCompletionEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_task_sends_email_when_marked_done(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $task = Task::create([
            'title' => 'Finish assignment',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->put(route('tasks.update', $task), [
                'title' => 'Finish assignment',
                'description' => '',
                'due_date' => '',
                'status' => 'done',
            ])
            ->assertRedirect(route('tasks.show', $task));

        Mail::assertSent(
            TaskCompletedMail::class,
            fn(TaskCompletedMail $mail) => $mail->task->is($task)
        );
    }

    public function test_updating_an_already_done_task_does_not_resend_email(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $task = Task::create([
            'title' => 'Already finished',
            'status' => 'done',
        ]);

        $this->actingAs($user)
            ->put(route('tasks.update', $task), [
                'title' => 'Edited finished task',
                'description' => '',
                'due_date' => '',
                'status' => 'done',
            ])
            ->assertRedirect(route('tasks.show', $task));

        Mail::assertNothingSent();
    }
}
