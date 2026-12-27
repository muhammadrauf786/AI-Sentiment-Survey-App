# AI Sentiment Survey App: Feedback Scoring Sketch

A Laravel sketch that collects open-ended feedback, queues a job, asks a model for a sentiment score and keywords, and averages processed scores on a dashboard.

Write-up with honest limits: https://muhammadrauf.com/ai-sentiment-survey-app-laravel-feedback-analysis/

## Honest scope first

This is a controller, a queued job, and a response model, not a survey platform. Do not run employee or customer surveys on it until the survey model, access control, theme taxonomy, and reporting below are built.

- Mock mode manufactures praise: when the key variable is absent or set to the literal word mock, every response is saved with score 0.8 and keywords fast, easy, great, plus a processed timestamp, unlabelled. Angry feedback becomes a healthy average.
- An empty key does not select mock mode. The live call fails, the exception is caught and logged, the queue records success, and the response keeps an empty processed time so it silently disappears from the dashboard. No tries, backoff, timeout, status, error field, or dead letter path.
- All routes are public, including the dashboard that loads every processed response. No authentication, authorisation, rate limit, captcha, invitation token, or duplicate control. Anyone can submit repeatedly, spend model budget, and read the feedback. Anonymous employee feedback is not anonymous here.
- There is no survey entity: no question, campaign, audience, dates, rating beside the open text, consent wording, or segment. Responses from different surveys and periods mix into one average with no count, distribution, response rate, trend, or comparison.
- Keywords are extracted and never counted. No taxonomy, codeframe, synonym normalisation, clustering, or keyword aggregation in the dashboard, despite the trending themes promise. Price, pricing, and expensive fragment into separate piles nobody totals.
- One blended score per response: no aspect sentiment, confidence, evidence, language detection, urgency, intent, or follow up flag. Half delighted and half furious averages to neutral.
- Model output is unvalidated: score is stored with no numeric or range check, keywords with no type check. Feedback is appended to the prompt, so a respondent can instruct the grader. The model name is hardcoded to an older generation, one paid call per response.
- Raw feedback is sent to an external model with no consent note, redaction, retention setting, or local only option. Names and sensitive details typed into the box travel with the text.
- Submission creates the row before dispatch, so a dispatch failure errors on saved feedback and invites duplicates. Duplicate jobs reprocess and overwrite without idempotency.
- The shell is missing: no form or dashboard views, base controller, artisan, bootstrap, configuration, environment example, migrations, factory, lockfile, or tests. Setup instructions reference files that do not exist. The old README contained a key shaped value in its setup example; it is removed here, and if it was ever real it must be revoked and rotated.

## What is in the code

- Survey controller with feedback validation capped at 2000 characters, storage, job dispatch, and a dashboard average query.
- Queued job that scores sentiment and extracts keywords, mock or live, with failure logging.
- Response model with feedback, sentiment score, keywords, and processed time casts.
- Requirements document, routes, and a front controller that requires a missing bootstrap.

## Installation

The committed code cannot assemble until the missing Laravel shell, views, migrations, and configuration are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/AI-Sentiment-Survey-App.git
cd AI-Sentiment-Survey-App
composer install
```

Keep it local with fixture feedback until the dashboard requires identity and mock results cannot enter reports.

## Configuration

Environment variable names referenced by the code and setup text:

- `OPENAI_API_KEY`
- `QUEUE_CONNECTION`

No environment example or boot time validation is committed. Mock mode is selected when the key variable is absent or equals the literal word mock, and mock scores are saved as real results, which must be fixed before any real use. Use placeholders only in documentation, never a real key.

## Testing

No test suite is committed. Before real use, add tests covering mock exclusion from reports, empty key failure visibility, score range and keyword type validation, prompt injection, dashboard authentication, duplicate submission, queue retry and backlog reporting, theme aggregation, and small group privacy.

Dependencies, Laravel, queue worker, and model were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell and schema: artisan, bootstrap, configuration, environment example, base controller, views, migrations for surveys, responses, and jobs, lockfile, tests.
2. Model the survey: question, campaign, audience, token, dates, rating beside open text, consent, safe segments.
3. Protect collection: dashboard authentication, rate limits, bot control, duplicates, minimum group sizes, retention.
4. Make mock explicit and excluded from reports; absent or empty key fails loudly at boot.
5. Validate output: clamped numeric score, fixed theme taxonomy with evidence, human review agreement rate.
6. Make processing observable: status, attempts, error, retries with backoff, backlog count, idempotency.
7. Report distribution, counts, response rate, theme direction over time, verbatims, and urgent alerts, not one average.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture feedback only in issues and tests, never real employee or customer comments or keys.

## License

MIT, see [LICENSE](LICENSE).
