"""
Canonical Section Mappings for The Hindu Club (#B1)
====================================================
Maps slot content types (thc_type) and categories to canonical section slugs:
- editorial-analysis
- current-affairs
- quiz
- upsc-exams
- glossary
- other-exams
"""

from typing import Optional, Dict

VALID_SECTIONS = [
    "editorial-analysis",
    "current-affairs",
    "quiz",
    "upsc-exams",
    "glossary",
    "other-exams",
]

# Canonical 1:1 map matching theme/thehinduclub-v25/inc/sections.php
SLOT_TYPE_SECTION_MAP: Dict[str, str] = {
    "what_to_read": "editorial-analysis",
    "reading_plan": "editorial-analysis",
    "editorial_1": "editorial-analysis",
    "editorial_2": "editorial-analysis",
    "editorial_3": "editorial-analysis",
    "hindi_editorial": "editorial-analysis",
    "current_affairs": "current-affairs",
    "pib_1": "current-affairs",
    "pib_2": "current-affairs",
    "explained": "current-affairs",
    "evening_recap": "current-affairs",
    "quiz": "quiz",
    "concept": "upsc-exams",
    "mains_answer": "upsc-exams",
    "state_psc": "other-exams",
    "glossary": "glossary",
}

CATEGORY_SECTION_MAP: Dict[str, str] = {
    # Editorial Analysis
    "editorial-analysis": "editorial-analysis",
    "editorial analysis": "editorial-analysis",
    "editorials": "editorial-analysis",
    "editorial": "editorial-analysis",
    "editorial-reading-plan": "editorial-analysis",
    "editorial reading plan": "editorial-analysis",
    "editorial-summary": "editorial-analysis",
    "what-to-read": "editorial-analysis",
    "what to read": "editorial-analysis",

    # Current Affairs
    "current-affairs": "current-affairs",
    "current affairs": "current-affairs",
    "daily-current-affairs": "current-affairs",
    "daily current affairs": "current-affairs",
    "pib-fact-sheet": "current-affairs",
    "pib fact sheet": "current-affairs",
    "pib": "current-affairs",
    "explained-decoded": "current-affairs",
    "explained decoded": "current-affairs",
    "explained": "current-affairs",
    "evening-recap": "current-affairs",
    "evening recap": "current-affairs",
    "recap": "current-affairs",

    # Quiz
    "quiz": "quiz",
    "daily-quiz": "quiz",
    "daily quiz": "quiz",
    "mcqs": "quiz",
    "prelims-quiz": "quiz",
    "prelims quiz": "quiz",

    # UPSC Exams
    "upsc-exams": "upsc-exams",
    "upsc exams": "upsc-exams",
    "upsc": "upsc-exams",
    "general-studies": "upsc-exams",
    "general studies": "upsc-exams",
    "gs-paper-1": "upsc-exams",
    "gs paper 1": "upsc-exams",
    "gs-paper-2": "upsc-exams",
    "gs paper 2": "upsc-exams",
    "gs-paper-3": "upsc-exams",
    "gs paper 3": "upsc-exams",
    "gs-paper-4": "upsc-exams",
    "gs paper 4": "upsc-exams",
    "concept-of-the-day": "upsc-exams",
    "concept of the day": "upsc-exams",
    "concept": "upsc-exams",
    "mains-answer": "upsc-exams",
    "mains answer": "upsc-exams",
    "mains-answer-writing": "upsc-exams",

    # Other Exams
    "other-exams": "other-exams",
    "other exams": "other-exams",
    "state-psc": "other-exams",
    "state psc": "other-exams",
    "bpsc": "other-exams",
    "uppsc": "other-exams",
    "banking": "other-exams",
    "ssc": "other-exams",
    "rrb": "other-exams",

    # Glossary
    "glossary": "glossary",
    "key-terms": "glossary",
    "key terms": "glossary",
    "vocabulary": "glossary",
}


def get_post_section(
    thc_type: Optional[str] = None,
    category: Optional[str] = None,
    title: Optional[str] = None,
) -> str:
    """Determine canonical section slug given thc_type, category, or title."""
    if thc_type and thc_type in SLOT_TYPE_SECTION_MAP:
        return SLOT_TYPE_SECTION_MAP[thc_type]

    if category:
        cat_clean = category.strip().lower()
        if cat_clean in CATEGORY_SECTION_MAP:
            return CATEGORY_SECTION_MAP[cat_clean]

    if title:
        t = title.lower()
        if "editorial" in t or "what to read" in t:
            return "editorial-analysis"
        if "current affairs" in t or "pib" in t or "explained" in t:
            return "current-affairs"
        if "quiz" in t or "mcq" in t:
            return "quiz"
        if "concept" in t or "mains" in t:
            return "upsc-exams"
        if "state psc" in t or "uppsc" in t or "bpsc" in t:
            return "other-exams"
        if "glossary" in t:
            return "glossary"

    return "editorial-analysis"
