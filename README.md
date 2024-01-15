# AI Sentiment Survey App

A SaaS analytics module that replaces standard 1-10 NPS surveys with open-ended feedback. The Laravel application collects textual responses, dispatches them to a background Queue worker, and uses an LLM to automatically score the sentiment and extract keywords. The results are visualized on an admin dashboard using Chart.js.

## Features
- **Open-Ended Surveys:** Simple frontend form for users to provide free-text feedback.
- **Asynchronous Processing:** Utilizes Laravel Queues to process the LLM calls in the background, keeping the user experience snappy.
- **AI Sentiment Analysis:** Automatically scores sentiment (-1.0 to 1.0) and extracts common themes/keywords.
- **Chart.js Dashboard:** Visualizes overall user satisfaction.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Set up environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Add your OpenAI Key and set the Queue Driver:
   ```text
   QUEUE_CONNECTION=database
   OPENAI_API_KEY="sk-..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server and the queue worker:
   ```bash
   php artisan serve
   php artisan queue:work
   ```
