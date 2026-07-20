# Automated Lead Generation & Outreach Engine

An end-to-end automation pipeline that discovers local business leads, qualifies them based on Google ratings, extracts contact information from business websites, generates AI-powered personalized outreach emails, and logs outreach results in a structured database.

---

# Project Overview

This project automates the complete lead generation workflow by allowing users to search for businesses based on a selected category and city. It collects business information, extracts website contact details, generates personalized outreach emails using AI, stores the collected data, and simulates email outreach while maintaining detailed execution logs.

---

# Architecture & Data Flow

```mermaid
graph TD
    A[Streamlit User Interface] -->|Business Category & City| B[Business Extractor]
    B -->|Google Places API| C[Business Profiles]
    C -->|Name, Website, Phone, Rating| D{Rating >= 3.5?}

    D -->|No| E[Skip Lead]
    D -->|Yes| F[Website Scraper]

    F -->|Extract Email| G{Email Found?}
    G -->|No| H[Log: No Email Found]
    G -->|Yes| I[AI Email Generator]

    I -->|Generate Personalized Email| J[Store Lead]

    J --> K[(SQLite / PostgreSQL)]

    K --> L[CSV Export]

    E --> K
    H --> K
```

---

# Project Structure

```
lead-generation-engine/
│
├── app/
│   ├── __init__.py
│   ├── main.py
│   ├── extractor.py
│   ├── ai_writer.py
│   ├── outreach.py
│   ├── storage.py
│   └── config.py
│
├── tests/
│   ├── __init__.py
│   ├── test_extractor.py
│   └── test_ai_writer.py
│
├── .env.example
├── requirements.txt
├── README.md
├── sample_output.csv
└── leads.db
```

---

# Features

* Streamlit-based user interface
* Google Places API integration
* Automatic business information extraction
* Website scraping using BeautifulSoup
* Email address extraction
* AI-generated personalized outreach emails
* Lead qualification using Google ratings
* SQLite and PostgreSQL support
* CSV export
* Outreach status logging
* Unit testing with Pytest

---

# Technology Stack

| Component             | Technology                     |
| --------------------- | ------------------------------ |
| Programming Language  | Python 3.11                    |
| User Interface        | Streamlit                      |
| Business Search       | Google Places API              |
| Website Scraping      | Requests + BeautifulSoup4      |
| AI Email Generation   | Anthropic Claude 3.5 Haiku     |
| Database              | SQLAlchemy (SQLite/PostgreSQL) |
| Environment Variables | python-dotenv                  |
| Testing               | Pytest                         |
| Package Manager       | uv                             |

---

# Installation

## 1. Create a Virtual Environment

```bash
uv venv --python 3.11
```

## 2. Activate the Virtual Environment

### Windows PowerShell

```powershell
.venv\Scripts\Activate.ps1
```

### Windows Command Prompt

```cmd
.venv\Scripts\activate.bat
```

### macOS / Linux

```bash
source .venv/bin/activate
```

## 3. Install Dependencies

```bash
uv pip install -r requirements.txt
```

---

# Environment Variables

Copy the example configuration file:

```bash
cp .env.example .env
```

Example:

```env
DATABASE_URL=sqlite:///leads.db

GOOGLE_PLACES_API_KEY=your_google_api_key

ANTHROPIC_API_KEY=your_anthropic_api_key
```

---

# Database Configuration

## SQLite (Recommended)

If no database URL is provided, the application automatically creates a local SQLite database named:

```
leads.db
```

No additional setup is required.

---

## PostgreSQL

Create a PostgreSQL database and update your `.env` file:

```env
DATABASE_URL=postgresql://username:password@localhost:5432/lead_generation_engine
```

The application automatically creates the required tables during startup.

---

# Running the Application

Launch the Streamlit dashboard:

```bash
streamlit run app/main.py
```

The application will be available at:

```
http://localhost:8501
```

---

# Workflow

1. Enter a Business Category.
2. Enter a City.
3. Click **Launch Outreach Engine**.
4. Businesses are retrieved using the Google Places API.
5. Businesses with ratings below **3.5** are skipped.
6. Business websites are scanned for email addresses.
7. Claude AI generates personalized outreach emails.
8. Results are stored in the database.
9. Leads can be exported as a CSV file.

---

# Running Tests

Execute the unit test suite:

```bash
pytest
```

---

# Sample Output

| Business Name | Rating | Email                                                 | Status               |
| ------------- | ------ | ----------------------------------------------------- | -------------------- |
| Smile Dental  | 4.8    | [info@smiledental.com](mailto:info@smiledental.com)   | Email Queued         |
| ABC Clinic    | 4.2    | [contact@abcclinic.com](mailto:contact@abcclinic.com) | Email Queued         |
| XYZ Dental    | 3.1    | Not Found                                             | Skipped (Low Rating) |

---

# Future Improvements

* Gmail API integration for real email delivery
* Multi-threaded website crawling
* Duplicate lead detection
* CRM integration (HubSpot, Salesforce)
* AI-based lead scoring
* Google Sheets and Airtable support
* Docker deployment
* Cloud hosting on AWS or Azure

---

# Author

**Muzammil Abbasi**

Automation & AI Engineer Internship Assessment

---

# License

This project was developed solely for the Humaitec Automation & AI Engineer Internship technical assessment.
