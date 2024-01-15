# Product Requirements Document (PRD)

**Project Title:** AI Sentiment Survey App
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** HR Teams, Customer Success.

## 1. Executive Summary & Objective
NPS (Net Promoter Score) surveys (1-10) lack nuance. The "AI Sentiment Survey App" sends a single, open-ended question to users ("How do you feel about our new app update?"). The Laravel backend collects the free-text responses and uses an LLM to automatically categorize the sentiment, cluster common complaints, and generate a dashboard report.

## 2. Core Features & Capabilities
- **Survey Generation:** A dynamic frontend form allowing users to submit feedback anonymously.
- **Batch Processing:** A Laravel Queue Worker processes incoming responses asynchronously, pinging the LLM to assign a Sentiment Score (-1.0 to 1.0) and extract keywords.
- **Analytics Dashboard:** Uses Chart.js on a Blade view to visualize the sentiment distribution and top trending keywords.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** Asynchronous Processing & Analytics.
- **Dependencies:** `openai-php/client`.

### 3.1 Required Directory Structure
```text
AI_Sentiment_Survey_App/
├── AI_Sentiment_Survey_App_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Jobs/ProcessSurveyResponse.php
│   ├── Http/Controllers/SurveyController.php
│   └── Models/SurveyResponse.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "SaaS Analytics" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Init AI Sentiment Survey App`.
  - **Commit 2:** Message: `Add frontend survey form and database models`.
  - **Commit 3:** Message: `Implement Laravel Queues for async LLM sentiment processing and Chart.js dashboard`.

## 5. Security & Edge Cases
- **XSS Prevention:** Users might submit malicious JavaScript in the open-ended text box (`<script>alert(1)</script>`). When rendering the responses on the dashboard, Laravel's Blade `{{ $response }}` syntax automatically escapes output, but any raw data passed to Chart.js must be strictly sanitized.
