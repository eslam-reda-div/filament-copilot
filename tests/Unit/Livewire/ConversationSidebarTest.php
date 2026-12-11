<?php

use EslamRedaDiv\FilamentCopilot\Livewire\ConversationSidebar;
use EslamRedaDiv\FilamentCopilot\Livewire\CopilotChat;
use EslamRedaDiv\FilamentCopilot\Services\ConversationManager;
use Livewire\Attributes\On;

it('ConversationSidebar class exists', function () {
    expect(class_exists(ConversationSidebar::class))->toBeTrue();
});

it('ConversationSidebar has required methods', function () {
    $methods = ['toggle', 'open', 'close', 'selectConversation', 'deleteConversation', 'newConversation'];

    foreach ($methods as $method) {
        expect(method_exists(ConversationSidebar::class, $method))->toBeTrue();
    }
});

it('ConversationSidebar has render method', function () {
    expect(method_exists(ConversationSidebar::class, 'render'))->toBeTrue();
});

it('loads the selected conversation when the sidebar event is received', function () {
    $user = createTestUser();
    copilotTestSwapFilament($user);
    $conversation = app(ConversationManager::class)->create($user, 'admin');
    $conversation->messages()->create(['role' => 'user', 'content' => 'A saved message']);

    $listener = (new ReflectionMethod(CopilotChat::class, 'loadConversation'))->getAttributes(On::class)[0]->newInstance();
    expect($listener->event)->toBe('copilot-load-conversation');

    $chat = copilotTestRecordingChat();
    $chat->loadConversation($conversation->id);
    expect($chat->conversationId)->toBe($conversation->id)
        ->and($chat->messages[0]['content'])->toBe('A saved message');
});
