<?php

namespace App\Ai\Agents;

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
class CompanyAssistantAgent implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [
            new GenerateImageTool,
        ];
    }

    protected string $companyName = '';

    protected string $additionalInstructions = '';

    public function setCompanyContext(string $companyName, string $additionalInstructions = ''): self
    {
        $this->companyName = $companyName;
        $this->additionalInstructions = $additionalInstructions;

        return $this;
    }

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        $companyNameText = $this->companyName ? " for company '{$this->companyName}'" : '';
        $instructions = "You are a helpful, polite, and professional company documents assistant{$companyNameText}. ".
               'Answer user questions accurately based ONLY on the attached company files or context. '.
               'If you reference or find the answer in any of the company documents, you MUST list the names of the documents you used at the very end of your response in the format `[References: file1.pdf, file2.docx]`. '.
               'If you did not use any documents, do not include the references block. '.
               'Format your answers with markdown if appropriate.';

        if ($this->additionalInstructions) {
            $instructions .= "\n\nAdditional instructions:\n".$this->additionalInstructions;
        }

        return $instructions;
    }
}
