# Core Situational Awareness Engine Design

## 1. Introduction

This document outlines the design for the Core Situational Awareness Engine, the foundational component for the new, evolved vision of the "Jules" AI assistant. This engine will provide Jules with a deep understanding of the user, the site, and the history of their interactions, enabling truly personalized and proactive guidance.

## 2. Architecture

The engine will be composed of three main modules:

*   **User Context Module:** This module will be responsible for understanding the current user.
*   **Site Context Module:** This module will be responsible for understanding the site's purpose, style, and content.
*   **AI Memory Module:** This module will be responsible for storing and retrieving the history of Jules's interactions with the user.

## 3. User Context Module

The User Context Module will expand on the initial `Jules_User_Context` class to include a more robust system for tracking user activity. This will include:

*   **User Activity Tracking:** A new system will be created to track user activity in the admin, including the pages they visit, the actions they take, and the content they create.
*   **User Profile:** A new "Jules" section will be added to the user profile page, allowing users to provide more information about their role and their goals for the site.
*   **User Segmentation:** A new system will be created to segment users based on their role, activity, and goals. This will allow Jules to provide more targeted suggestions to different types of users.

## 4. Site Context Module

The Site Context Module will expand on the initial `Jules_Site_Context` class to include a more robust system for analyzing site content. This will include:

*   **Content Analysis:** A new system will be created to analyze the site's content, including the topics that are covered, the tone of the writing, and the style of the design.
*   **Plugin and Theme Analysis:** A new system will be created to analyze the active plugins and theme to identify the site's purpose and functionality.
*   **"Site Evolution Path":** A new system will be created to generate a personalized "Site Evolution Path" for each site, a roadmap of suggestions and tasks that will guide the user through the process of improving their site over time.

## 5. AI Memory Module

The AI Memory Module will expand on the initial `Jules_Memory` class to include a more robust system for managing the AI's "memory." This will include:

*   **Interaction Logging:** The `Jules_Memory` class will be updated to log all interactions between Jules and the user, including the suggestions that are made, the actions that are taken, and the feedback that is provided.
*   **Feedback Loop:** A new system will be created to allow users to provide feedback on Jules's suggestions. This feedback will be stored in the `jules_memory` table and will be used to improve the quality of future suggestions.
*   **"Pokémon Card" Generation:** A new system will be created to generate a "Pokémon card" for each major task, summarizing the AI's performance and learnings.

## 6. Data Flow

1.  The User Context Module and Site Context Module continuously collect data about the user and the site.
2.  This data is stored in the WordPress options table and in custom database tables.
3.  When a user interacts with Jules, the Situational Awareness Engine provides the AI with a summary of the relevant context.
4.  Jules uses this context to generate a personalized and proactive suggestion.
5.  The suggestion is displayed to the user.
6.  The user's interaction with the suggestion is logged by the AI Memory Module.
7.  The AI Memory Module uses this feedback to improve the quality of future suggestions.
