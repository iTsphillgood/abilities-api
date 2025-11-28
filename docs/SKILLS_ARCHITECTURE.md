# Jules "Skills" Architecture

## 1. Introduction

This document outlines the design for the "Skills" architecture of the "Jules" AI assistant. This architecture is inspired by the Claude Agent Skills system, and it is designed to provide a modular and extensible way to add new capabilities to Jules.

## 2. The "Skill" Concept

A "Skill" is a self-contained package of expertise that Jules can invoke when relevant to the task at hand. Skills are not executable code. They are specialized prompt templates that inject domain-specific instructions into the conversation context.

## 3. The "Skill" Structure

Each Skill will be a directory that contains the following files:

*   **`skill.json`:** This file will contain the metadata for the Skill, including its name, description, and a list of the prompts that it provides.
*   **`prompts/`:** This directory will contain the prompt templates for the Skill. Each prompt will be a plain text file that contains the instructions that will be injected into the conversation context.

## 4. The "Skill" Lifecycle

The Skill lifecycle consists of the following four phases:

1.  **Discovery:** When a user interacts with Jules, the Situational Awareness Engine will provide the AI with a summary of the relevant context. Jules will then use this context to identify the Skills that are relevant to the user's request.
2.  **Invocation:** Jules will invoke a Skill by injecting one of its prompt templates into the conversation context.
3.  **Execution:** The AI model will then use the modified conversation context to generate a response.
4.  **Feedback:** The user's interaction with the response will be logged by the AI Memory Module, and this feedback will be used to improve the quality of future suggestions.

## 5. Example "Skill"

Here is an example of a "Skill" for analyzing the security of a PHP code snippet:

**`skills/php-security-analysis/skill.json`**

```json
{
  "name": "PHP Security Analysis",
  "description": "Analyzes a PHP code snippet for common security vulnerabilities.",
  "prompts": [
    "analyze-for-vulnerabilities"
  ]
}
```

**`skills/php-security-analysis/prompts/analyze-for-vulnerabilities.txt`**

```
Please analyze the following PHP code for security vulnerabilities. Provide a summary of your findings, including the type of vulnerability, the line number where it occurs, and a recommendation for how to fix it.

Here is the code:

```php
{{code}}
```
```

## 6. Conclusion

The "Skills" architecture will provide a modular and extensible way to add new capabilities to Jules. This architecture will allow us to create a rich ecosystem of Skills that will make Jules a more powerful and versatile AI assistant.
