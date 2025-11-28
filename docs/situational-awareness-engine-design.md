# Core Situational Awareness Engine Design

## 1. Introduction

This document outlines the design for the Core Situational Awareness Engine, the foundational component for the new, evolved vision of the "Jules" AI assistant. This engine will provide Jules with a deep understanding of the user, the site, and the history of their interactions, enabling truly personalized and proactive guidance.

## 2. Architecture

The engine will be composed of three main modules:

*   **User Context Module:** This module will be responsible for understanding the current user.
*   **Site Context Module:** This module will be responsible for understanding the site's purpose, style, and content.
*   **AI Memory Module:** This module will be responsible for storing and retrieving the history of Jules's interactions with the user, and it will be powered by the Jules Data Nexus.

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

## 5. AI Memory Module (Powered by the Jules Data Nexus)

The AI Memory Module will be powered by the Jules Data Nexus, a new, advanced data architecture for the JOS. The Data Nexus will use a two-tiered, hybrid approach to data storage, separating "hot" (recent, transactional) memory from "cold" (historical, analytical) storage.

*   **"Hot" Tier (MySQL):** The existing `jules_memory` custom database table will serve as the "hot" tier. This tier will store recent, transactional data, such as the last few interactions between Jules and the user.
*   **"Cold" Tier (File System):** The "cold" tier will be a file-based storage system that will store historical, analytical data. This will allow Jules to perform complex analysis on long-term user behavior without impacting site performance.
*   **"Vector" Tier (Vector Database):** The "vector" tier will be a vector database that will store semantic embeddings of site content, user actions, and Jules's own suggestions. This is the key to unlocking true contextual understanding and retrieval-augmented generation (RAG) for Jules.

## 6. Data Flow

1.  All data will be written to the "hot" tier in real-time.
2.  A daily cron job will move data from the "hot" tier to the "cold" tier.
3.  A separate cron job will generate vector embeddings for all new content and store them in the "vector" tier.
4.  When Jules needs to access data, it will use the Data API to query the appropriate tier.
