# Proactive Site Audit System Design

This document outlines the design for the Proactive Site Audit System, a new feature for the "Jules" AI assistant.

## 1. Overview

The Proactive Site Audit System will be a modular and extensible system that continuously monitors a WordPress site for potential improvements in performance, SEO, security, and content quality. The system will be proactive, triggering audits based on specific events and user actions. The results of the audit will be displayed on the "Jules" admin page in a user-friendly format, with actionable suggestions for how to address each issue.

## 2. Architecture

The system will be composed of the following components:

*   **Audit Scheduler:** A `WP-Cron` event will be scheduled to run on a daily basis. This event will trigger the audit process.
*   **Proactive Triggers:** A set of event listeners will trigger audits based on specific user actions, such as the activation of a new plugin.
*   **Audit Runner:** A function will be responsible for running all the registered audit checks.
*   **Audit Checks:** A set of functions, each responsible for performing a specific audit check. These checks will be registered as new "abilities."
*   **Data Storage:** The audit results will be stored in a single WordPress option, `jules_audit_results`, as a JSON object.
*   **User Interface:** The audit results will be displayed on the "Jules" admin page.

## 3. New Abilities

The following new abilities will be created:

*   **`jules/audit-performance`**: This ability will check for common performance bottlenecks.
    *   Check for the number of active plugins.
    *   Check for the presence of a caching plugin.
    *   Check for large image files that need optimization.
*   **`jules/audit-seo`**: This ability will check for basic on-page SEO issues.
    *   Check for posts without a focus keyword (if a popular SEO plugin like Yoast or Rank Math is installed).
    *   Check for posts with missing meta descriptions.
    *   Check for images with missing alt text.
    *   Check for broken internal links.
*   **`jules/audit-security`**: This ability will check for common security vulnerabilities.
    *   Check if the WordPress version is up to date.
    *   Check if all plugins and themes are up to date.
    *   Check if the `WP_DEBUG` constant is set to `false` on a production environment.
    *   Check for the presence of a security plugin.
*   **`jules/audit-woocommerce`**: This ability will check for common issues with WooCommerce stores.

## 4. Proactive Triggers

The following proactive triggers will be implemented:

*   **WooCommerce Activation:** When the WooCommerce plugin is activated, the `jules/audit-woocommerce` ability will be triggered.

## 5. Extensibility

The system will be extensible through the following filters:

*   **`jules_audit_checks`**: This filter will allow other plugins and themes to register their own audit checks.
*   **`jules_proactive_triggers`**: This filter will allow other plugins and themes to register their own proactive triggers.

## 6. Data Storage

The audit results will be stored in a single WordPress option, `jules_audit_results`. The data will be stored as a JSON object with the following structure:

```json
{
  "timestamp": 1678886400,
  "results": {
    "performance": [
      {
        "id": "too-many-plugins",
        "title": "Too Many Active Plugins",
        "description": "You have a large number of active plugins. Consider deactivating and deleting any that are not essential.",
        "status": "warning"
      }
    ],
    "seo": [],
    "security": []
  }
}
```

## 7. User Interface

The audit results will be displayed on the "Jules" admin page. The results will be grouped by category (Performance, SEO, Security). Each result will include a title, a description of the issue, and a suggested action.
