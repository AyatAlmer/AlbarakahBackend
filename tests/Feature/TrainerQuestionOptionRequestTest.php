<?php

namespace Tests\Feature;

use App\Http\Requests\Trainer\QuestionOption\StoreQuestionOptionRequest;
use App\Http\Requests\Trainer\QuestionOption\UpdateQuestionOptionRequest;
use App\Models\User;
use Tests\TestCase;

class TrainerQuestionOptionRequestTest extends TestCase
{
    public function test_trainer_can_authorize_store_question_option_request(): void
    {
        $trainer = new User([
            'role' => 'trainer',
        ]);

        $request = new StoreQuestionOptionRequest();
        $request->setUserResolver(fn () => $trainer);

        $this->assertTrue($request->authorize());
        $this->assertSame([
            'option_text' => ['required', 'string', 'max:255'],
            'is_correct' => ['boolean'],
        ], $request->rules());
    }

    public function test_trainer_can_authorize_update_question_option_request(): void
    {
        $trainer = new User([
            'role' => 'trainer',
        ]);

        $request = new UpdateQuestionOptionRequest();
        $request->setUserResolver(fn () => $trainer);

        $this->assertTrue($request->authorize());
        $this->assertSame([
            'option_text' => ['sometimes', 'required', 'string', 'max:255'],
            'is_correct' => ['sometimes', 'boolean'],
        ], $request->rules());
    }
}
