# urlcv/rejected-candidate-time-wasted-calculator

Calculate how much time job seekers waste on applications that never progress — with stage breakdowns, what-if scenarios, and shareable results.

> **Live demo:** [urlcv.com/tools/rejected-candidate-time-wasted-calculator](https://urlcv.com/tools/rejected-candidate-time-wasted-calculator)
> This package powers the free Rejected Candidate Time Wasted Calculator on **[URLCV](https://urlcv.com)** — the recruitment platform that helps agencies present candidates professionally.

---

## What this tool does

Job hunting is a job in itself. This calculator helps you visualise exactly how much time you're pouring into applications that never progress — and where you can claw some of it back.

### Quick mode (3 inputs)

- **Roles applied** — how many jobs you've applied for
- **Average minutes per application** — time spent per application
- **Rejection/ghosting rate** — percentage of applications that went nowhere

### Detailed mode

Break your per-application time into stages:

- CV tailoring
- Cover letter writing
- Form filling
- Assessments / tests
- Follow-up & admin

See which stage is your biggest time sink.

### What-if scenarios

Use sliders to test "what if my rejection rate was lower?" or "what if I spent less time per application?" and see the hours you'd save instantly.

### Additional features

- **Flexible period selector** — last 30, 60, or 90 days, or a custom period
- **Response-rate alternative** — enter replies received vs total applications to auto-calculate rejection rate
- **Opportunity cost** — enter your hourly value to translate wasted time into a money figure
- **Weekly load translation** — see effort as hours/week and "evenings per week"
- **Conversion funnel** — optional apply-to-interview and interview-to-offer rates
- **Shareable summary** — copy a formatted summary for social media
- **Shareable URL** — all inputs are persisted in query params for exact scenario sharing
- **Actionable tips** — practical suggestions based on your results

All calculations run in the browser via Alpine.js — no server round-trip and no data is stored.

---

## Live tool

Use the hosted version at:

- **[urlcv.com/tools/rejected-candidate-time-wasted-calculator](https://urlcv.com/tools/rejected-candidate-time-wasted-calculator)**

---

## Installation

```bash
composer require urlcv/rejected-candidate-time-wasted-calculator
```

In a Laravel app the service provider is auto-discovered and registers the Blade view used by URLCV.

---

## About URLCV

[URLCV](https://urlcv.com) is a recruitment platform for agencies. It helps recruiters present candidates professionally with branded shortlists, structured CV parsing, and candidate tracking.

Explore all free tools at **[urlcv.com/tools](https://urlcv.com/tools)**.

---

## License

MIT — use, modify, and integrate freely in your own projects.
