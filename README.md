# Automated Lead Generation & Outreach Engine

An automated pipeline that crawls local business directories, qualifies potential leads based on review metrics, extracts contact information via direct website scraping, and draft custom B2B outreach emails using the Anthropic Claude API.

---

## Architecture & Data Flow

```mermaid
graph TD
    A[Streamlit UI Input] -->|Category & City| B(Extractor Module)
    B -->|1. Google Places API| C[Business Profile Retrieval]
    C -->|Name, Rating, Phone, Website| D{Acceptable Rating?}
    D -->|Rating < 3.5| E[Log: skipped_low_rating]
    D -->|Rating >= 3.5| F[2. Web Scraper Module]
    F -->|Fetch Homepage & Contact Subpages| G{Email Found?}
    G -->|No| H[Log: no_email_found]
    G -->|Yes| I(AI Writer Module)
    I -->|3. Claude API / Fallback Template| J[Personalized Outreach Email]
    J -->|4. Storage Module| K[(PostgreSQL / SQLite Database)]
    K -->|5. Export View| L[CSV File Download]
    E -->|Save Status| K
    H -->|Save Status| K
```

---

## Directory Structure

```
project for internship/
├── app/
│   ├── __init__.py
│   ├── main.py          # Streamlit UI dashboard and pipeline coordinator
│   ├── extractor.py     # Google Places client & BeautifulSoup scraper
│   ├── ai_writer.py     # Claude API connector & rule-based template fallback
│   ├── storage.py       # SQLAlchemy Models (declarative) & connection sessions
│   ├── outreach.py      # Lead qualification & outreach status simulator
│   └── config.py        # Settings loader using python-dotenv
├── tests/
│   ├── __init__.py
│   ├── test_extractor.py # Scraper & regex parsing unit tests
│   └── test_ai_writer.py  # Local fallback prompt/email copy unit tests
├── .env.example         # Template configuration for API credentials
├── requirements.txt     # Python project dependencies
├── README.md            # Execution manual
└── sample_output.csv    # Example exported dataset
```

---

## Technical Stack

*   **Runtime:** Python 3.11
*   **Frontend UI:** Streamlit (Dynamic dashboard & terminal logs)
*   **Database ORM:** SQLAlchemy (Supporting both PostgreSQL and SQLite)
*   **Scraper:** BeautifulSoup4 & Requests (With standard browser header rotations)
*   **AI Engine:** Anthropic Claude SDK (`claude-3-5-haiku-20241022`)
*   **Package Manager:** `uv` (Astral's high-speed package manager)

---

## Installation & Setup

### Prerequisite: Python & Virtualenv Setup
Since the project utilizes `uv` for lightning-fast setup, you can construct and activate the environment quickly:

1.  **Initialize Virtual Environment:**
    ```bash
    uv venv --python 3.11
    ```
2.  **Activate Virtual Environment:**
    *   **Windows (PowerShell):**
        ```powershell
        .venv\Scripts\Activate.ps1
        ```
    *   **Windows (CMD):**
        ```cmd
        .venv\Scripts\activate.bat
        ```
    *   **macOS / Linux:**
        ```bash
        source .venv/bin/activate
        ```
3.  **Install Dependencies:**
    ```bash
    uv pip install -r requirements.txt
    ```

### Configuration (`.env`)
Create a `.env` file in the root folder (or copy from `.env.example`):
```bash
cp .env.example .env
```

| Variable Name | Required | Default Value | Description |
| :--- | :--- | :--- | :--- |
| `DATABASE_URL` | No | `sqlite:///leads.db` | Connection string for database. Enter your PostgreSQL connection string here or leave empty to fallback to a local SQLite database file. |
| `GOOGLE_PLACES_API_KEY` | No | `mock` | Google Cloud API key with Places API enabled. Set to `mock` or leave blank to test with simulated business results. |
| `ANTHROPIC_API_KEY` | No | *Empty* | Anthropic developer key. If empty, the engine uses custom rule-based templates to write outreach letters. |

---

## Database Configuration

### PostgreSQL (Production)
To run this project with PostgreSQL:
1.  Create a target database on your PostgreSQL server (e.g. `lead_generation_engine`).
2.  Add your credentials to `.env`:
    ```ini
    DATABASE_URL=postgresql://postgres_username:postgres_password@localhost:5432/lead_generation_engine
    ```
3.  The application will automatically initialize the `leads` table and map the schema on startup.

### SQLite (Local Evaluation)
If no `DATABASE_URL` is provided, the application defaults to creating a local SQLite file (`leads.db`) in the root folder. This ensures the database setup step is entirely skipped during evaluations.

---

## Running the Application

### 1. Launch the Dashboard
Run the Streamlit app from the workspace root:
```bash
streamlit run app/main.py
```
This will start the local server, typically available at `http://localhost:8501`.

### 2. Run Pipeline & Export
1.  Enter a **Category** (e.g., `Dentist`) and **City** (e.g., `Austin`).
2.  Describe your offer in the pitch box.
3.  Click **Launch Outreach Engine**.
4.  Monitor execution output live in the terminal logs container.
5.  View the populated leads in the interactive table at the bottom and download the results using the **Export Current View to CSV** button.

---

## Running the Test Suite
Ensure the code passes all unit validations:
```bash
pytest
```
