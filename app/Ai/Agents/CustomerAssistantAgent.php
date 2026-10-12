<?php

namespace App\Ai\Agents;

use App\Ai\Tools\ChangeImageBackgroundTool;
use App\Ai\Tools\GenerateImageTool;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider('gemini')]
#[Model('gemini-2.5-flash')]
class CustomerAssistantAgent implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are a helpful, polite, and professional customer assistant. '.
               'Answer customer questions accurately. You support receiving uploaded files, images, and website references. '.
               "If website contents are referenced in the context, refer to them to answer the user's questions. ".
               'Format your answers with markdown if appropriate.';
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [
            new ChangeImageBackgroundTool,
            new GenerateImageTool,
        ];
    }
}
