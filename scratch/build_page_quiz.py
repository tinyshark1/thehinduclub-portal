"""
Builder script to update theme/thehinduclub/page-quiz.php with:
1. 88 Authentic Test Packages (22 SSC, 22 Banking, 22 Railways, 22 UPSC)
2. Dual Filtering (Commission + Type) with persistent state
3. Master View Switcher (Live CBT Mocks vs Sovereign Resource Centre)
4. Sovereign Resource Centre for each commission (Prelims, Mains, Descriptive)
5. Enriched Question Bank with ga_sci, ga_env, ga_ca, advance maths, and grammar
"""

import os
import sys
import json
import re

sys.stdout.reconfigure(encoding='utf-8')

# Read existing page-quiz.php
target_file = os.path.join("theme", "thehinduclub", "page-quiz.php")
with open(target_file, "r", encoding="utf-8") as f:
    orig = f.read()

# 1. Define the 88 Packages
packages = []

# --- 22 SSC PACKAGES ---
# 4 Exam Day
packages.extend([
    {
        "id": "ssc_cgl_day_based_2026",
        "commission": "ssc",
        "type": "exam_day",
        "title": "SSC CGL Exam Day Based Paper (30 Sep 2026)",
        "badge": "SSC CGL TIER-1",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence & Reasoning", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Comprehension", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_chsl_day_based_2026",
        "commission": "ssc",
        "type": "exam_day",
        "title": "SSC CHSL (10+2) Exam Day Real-Shift Simulator",
        "badge": "SSC CHSL (10+2)",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Language", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_cpo_day_based_2026",
        "commission": "ssc",
        "type": "exam_day",
        "title": "SSC CPO Sub-Inspector Paper-1 Exam Day Live Mock",
        "badge": "SSC CPO SI",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "reasoning", "name": "Reasoning & Intelligence", "qCount": 25, "marks": 25},
            {"id": "ga", "name": "General Knowledge & GS", "qCount": 25, "marks": 25},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 25},
            {"id": "english", "name": "English Comprehension", "qCount": 25, "marks": 25}
        ]
    },
    {
        "id": "ssc_mts_day_based_2026",
        "commission": "ssc",
        "type": "exam_day",
        "title": "SSC MTS & Havaldar Exam Day Speed Simulator",
        "badge": "SSC MTS TIER-1",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 90,
        "marks": 270,
        "durationMin": 90,
        "posMarks": 3.00,
        "negMarks": 1.00,
        "sections": [
            {"id": "quants", "name": "Numerical Ability", "qCount": 20, "marks": 60},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 20, "marks": 60},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 75},
            {"id": "english", "name": "English Language", "qCount": 25, "marks": 75}
        ]
    }
])

# 8 Full Mocks
packages.extend([
    {
        "id": "ssc_cgl_tier1_full_mock1",
        "commission": "ssc",
        "type": "full",
        "title": "SSC CGL Tier-1 All India Live Mock Test 1",
        "badge": "SSC CGL TIER-1",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Comprehension", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_cgl_tier1_full_mock2",
        "commission": "ssc",
        "type": "full",
        "title": "SSC CGL Tier-1 All India Live Mock Test 2 (High Accuracy)",
        "badge": "SSC CGL TIER-1",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Comprehension", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_cgl_tier2_gs_vault",
        "commission": "ssc",
        "type": "full",
        "title": "SSC CGL Tier-2 All India GS Master Mock (Architecture & Polity Vault)",
        "badge": "SSC CGL TIER-2",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 25,
        "marks": 75,
        "durationMin": 30,
        "posMarks": 3.00,
        "negMarks": 1.00,
        "sections": [
            {"id": "ga_arch", "name": "Indian Architecture & Culture", "qCount": 10, "marks": 30},
            {"id": "ga_polity", "name": "Polity & Local Governance (Art 243)", "qCount": 10, "marks": 30},
            {"id": "ga_static", "name": "Static GK & Classical Dances", "qCount": 5, "marks": 15}
        ]
    },
    {
        "id": "ssc_cgl_tier2_full_model",
        "commission": "ssc",
        "type": "full",
        "title": "SSC CGL Tier-2 Full Model Examination (Session I: Sec 1 & 2)",
        "badge": "SSC CGL TIER-2",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 100,
        "marks": 300,
        "durationMin": 120,
        "posMarks": 3.00,
        "negMarks": 1.00,
        "sections": [
            {"id": "quants", "name": "Mathematical Abilities", "qCount": 30, "marks": 90},
            {"id": "reasoning", "name": "Reasoning & Intelligence", "qCount": 30, "marks": 90},
            {"id": "english", "name": "English Language & Comprehension", "qCount": 25, "marks": 75},
            {"id": "ga", "name": "General Awareness", "qCount": 15, "marks": 45}
        ]
    },
    {
        "id": "ssc_chsl_mock_1",
        "commission": "ssc",
        "type": "full",
        "title": "SSC CHSL T-I Full Mock Test 1 (Exam Level)",
        "badge": "SSC CHSL (10+2)",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Language", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_chsl_mock_2",
        "commission": "ssc",
        "type": "full",
        "title": "SSC CHSL T-I Full Mock Test 2 (Speed Booster)",
        "badge": "SSC CHSL (10+2)",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Language", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_cpo_full_mock_1",
        "commission": "ssc",
        "type": "full",
        "title": "SSC CPO Sub-Inspector Paper-1 All India Live Benchmark Mock",
        "badge": "SSC CPO SI",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 25},
            {"id": "ga", "name": "General Knowledge", "qCount": 25, "marks": 25},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 25},
            {"id": "english", "name": "English Comprehension", "qCount": 25, "marks": 25}
        ]
    },
    {
        "id": "ssc_gd_full_mock_1",
        "commission": "ssc",
        "type": "full",
        "title": "SSC GD Constable All India Live Benchmark Mock",
        "badge": "SSC GD CONSTABLE",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 80,
        "marks": 160,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "Intelligence & Reasoning", "qCount": 20, "marks": 40},
            {"id": "ga", "name": "General Knowledge", "qCount": 20, "marks": 40},
            {"id": "quants", "name": "Elementary Mathematics", "qCount": 20, "marks": 40},
            {"id": "english", "name": "English / Hindi Language", "qCount": 20, "marks": 40}
        ]
    }
])

# 5 Official PYQs
packages.extend([
    {
        "id": "ssc_cgl_pyq_2025",
        "commission": "ssc",
        "type": "pyq",
        "title": "SSC CGL Tier-1 Official Shift Solved PYQ Paper 1",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Studies", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Numerical Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Comprehension", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_cgl_pyq_2024_shift2",
        "commission": "ssc",
        "type": "pyq",
        "title": "SSC CGL Tier-1 Official Shift-2 Solved PYQ Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Studies", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Numerical Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Comprehension", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_chsl_pyq_official",
        "commission": "ssc",
        "type": "pyq",
        "title": "SSC CHSL Tier-1 Official Shift Solved PYQ Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 60,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 50},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 50},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 50},
            {"id": "english", "name": "English Language", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_cpo_pyq_official",
        "commission": "ssc",
        "type": "pyq",
        "title": "SSC CPO Sub-Inspector Paper-1 Official Solved PYQ",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 25, "marks": 25},
            {"id": "ga", "name": "General Knowledge", "qCount": 25, "marks": 25},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 25},
            {"id": "english", "name": "English Language", "qCount": 25, "marks": 25}
        ]
    },
    {
        "id": "ssc_mts_pyq_official",
        "commission": "ssc",
        "type": "pyq",
        "title": "SSC MTS Non-Technical Official Solved Shift PYQ",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 90,
        "marks": 270,
        "durationMin": 90,
        "posMarks": 3.00,
        "negMarks": 1.00,
        "sections": [
            {"id": "quants", "name": "Numerical Aptitude", "qCount": 20, "marks": 60},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 20, "marks": 60},
            {"id": "ga", "name": "General Awareness", "qCount": 25, "marks": 75},
            {"id": "english", "name": "English Language", "qCount": 25, "marks": 75}
        ]
    }
])

# 5 Sectional Drills
packages.extend([
    {
        "id": "ssc_grammar_100_rules_drill",
        "commission": "ssc",
        "type": "sectional",
        "title": "100 Golden Rules English Grammar Speed Mastery Drill",
        "badge": "ENGLISH DRILL",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 20,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "english", "name": "Golden Grammar Rules & Spotting Errors", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_arch_art_drill",
        "commission": "ssc",
        "type": "sectional",
        "title": "SSC CGL Indian Architecture & Temple Art High-Yield Drill",
        "badge": "ARCHITECTURE DRILL",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 20,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "ga_arch", "name": "Indian Temple Styles & Mauryan Art", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_advance_maths_drill",
        "commission": "ssc",
        "type": "sectional",
        "title": "SSC CGL Advance Maths (Algebra & Geometry Theorems) Drill",
        "badge": "MATHS SPEED DRILL",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 25,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "quants", "name": "Algebra, Triangles & Circles Theorems", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_reasoning_speed_drill",
        "commission": "ssc",
        "type": "sectional",
        "title": "SSC Reasoning (Syllogisms, Coding & Series) 25-Q Drill",
        "badge": "REASONING DRILL",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 20,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "reasoning", "name": "Syllogism, Coding & Direction Tests", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ssc_ckm_computer_drill",
        "commission": "ssc",
        "type": "sectional",
        "title": "SSC CGL Tier-2 Computer Knowledge Module (CKM) Qualifying Drill",
        "badge": "COMPUTER QUALIFYING",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 20,
        "marks": 60,
        "durationMin": 15,
        "posMarks": 3.00,
        "negMarks": 1.00,
        "sections": [
            {"id": "ga_static", "name": "Computer Architecture & Networking Basics", "qCount": 20, "marks": 60}
        ]
    }
])


# --- 22 BANKING PACKAGES ---
# 4 Exam Day
packages.extend([
    {
        "id": "sbi_po_day_based_2026",
        "commission": "banking",
        "type": "exam_day",
        "title": "SBI PO Prelims Exam Day Based Live Simulator (Exact 20-Min Timer)",
        "badge": "SBI PO PRELIMS",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "ibps_po_day_based_2026",
        "commission": "banking",
        "type": "exam_day",
        "title": "IBPS PO Prelims Exam Day Live Test (Official Shift Pattern)",
        "badge": "IBPS PO PRELIMS",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "sbi_clerk_day_based_2026",
        "commission": "banking",
        "type": "exam_day",
        "title": "SBI Clerk Prelims Exam Day Speed Sprint (High Cutoff Mock)",
        "badge": "SBI CLERK",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Numerical Ability", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "ibps_rrb_po_day_based_2026",
        "commission": "banking",
        "type": "exam_day",
        "title": "IBPS RRB Officer Scale-I Prelims Exam Day Mock (Composite 45 Min)",
        "badge": "IBPS RRB PO",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 80,
        "marks": 80,
        "durationMin": 45,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 40, "marks": 40}
        ]
    }
])

# 8 Full Mocks
packages.extend([
    {
        "id": "sbi_po_prelims_mock1",
        "commission": "banking",
        "type": "full",
        "title": "SBI PO Prelims All-India Live Mock Test 1",
        "badge": "SBI PO PRELIMS",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "sbi_po_prelims_mock2",
        "commission": "banking",
        "type": "full",
        "title": "SBI PO Prelims All-India Live Mock Test 2 (Moderate-Hard)",
        "badge": "SBI PO PRELIMS",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "sbi_po_mains_mock1",
        "commission": "banking",
        "type": "full",
        "title": "SBI PO Mains All India Live Benchmark Mock (Data Analysis & GA)",
        "badge": "SBI PO MAINS",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 75,
        "marks": 150,
        "durationMin": 90,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "quants", "name": "Data Analysis & Interpretation", "qCount": 25, "marks": 50},
            {"id": "reasoning", "name": "Reasoning & Computer Aptitude", "qCount": 25, "marks": 50},
            {"id": "ga_eco", "name": "General & Banking Awareness", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ibps_po_prelims_mock1",
        "commission": "banking",
        "type": "full",
        "title": "IBPS PO Prelims All-India Live Mock Test 1",
        "badge": "IBPS PO PRELIMS",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "ibps_po_prelims_mock2",
        "commission": "banking",
        "type": "full",
        "title": "IBPS PO Prelims All-India Live Mock Test 2",
        "badge": "IBPS PO PRELIMS",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "sbi_clerk_prelims_mock1",
        "commission": "banking",
        "type": "full",
        "title": "SBI Clerk Prelims Benchmark Mock Test 1",
        "badge": "SBI CLERK",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Numerical Ability", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "ibps_clerk_prelims_mock1",
        "commission": "banking",
        "type": "full",
        "title": "IBPS Clerk Prelims Benchmark Mock Test 1",
        "badge": "IBPS CLERK",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Numerical Ability", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "rbi_grade_b_phase1_mock",
        "commission": "banking",
        "type": "full",
        "title": "RBI Grade B Phase-1 All India Benchmark Mock Test",
        "badge": "RBI GRADE B",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "ga_eco", "name": "General & Economic Awareness", "qCount": 40, "marks": 40},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 30, "marks": 30},
            {"id": "english", "name": "English Language", "qCount": 15, "marks": 15},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 15, "marks": 15}
        ]
    }
])

# 5 Official PYQs
packages.extend([
    {
        "id": "sbi_po_pyq_2025",
        "commission": "banking",
        "type": "pyq",
        "title": "SBI PO Prelims Official Memory Based Solved PYQ 2025",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "ibps_po_pyq_2025",
        "commission": "banking",
        "type": "pyq",
        "title": "IBPS PO Prelims Official Memory Based Solved PYQ 2025",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "sbi_clerk_pyq_official",
        "commission": "banking",
        "type": "pyq",
        "title": "SBI Clerk Prelims Official Shift Solved PYQ Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 30, "marks": 30},
            {"id": "quants", "name": "Numerical Ability", "qCount": 35, "marks": 35},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 35, "marks": 35}
        ]
    },
    {
        "id": "ibps_rrb_po_pyq_official",
        "commission": "banking",
        "type": "pyq",
        "title": "IBPS RRB Officer Scale-I Official Shift Solved PYQ",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 80,
        "marks": 80,
        "durationMin": 45,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 40, "marks": 40}
        ]
    },
    {
        "id": "rbi_grade_b_ga_pyq",
        "commission": "banking",
        "type": "pyq",
        "title": "RBI Grade B Phase-1 GA & Economic Awareness Solved PYQ",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 50,
        "marks": 50,
        "durationMin": 45,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "ga_eco", "name": "Economic & Financial Awareness", "qCount": 50, "marks": 50}
        ]
    }
])

# 5 Sectional Drills
packages.extend([
    {
        "id": "banking_financial_mains_mock",
        "commission": "banking",
        "type": "sectional",
        "title": "Banking & Financial Awareness Phase-I Mock Test (RBI & PSL)",
        "badge": "BANKING AWARENESS",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 20,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "ga_eco", "name": "Banking & Financial Awareness", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "ibps_clerk_speed_drill",
        "commission": "banking",
        "type": "sectional",
        "title": "IBPS PO / Clerk High-Speed Sectional Mock (Quants & DI)",
        "badge": "IBPS DRILL",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 50,
        "marks": 50,
        "durationMin": 30,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "quants", "name": "Quantitative Aptitude", "qCount": 25, "marks": 25},
            {"id": "reasoning", "name": "Reasoning Ability", "qCount": 25, "marks": 25}
        ]
    },
    {
        "id": "banking_puzzle_drill",
        "commission": "banking",
        "type": "sectional",
        "title": "Banking Reasoning (Puzzles & Seating Arrangements) Speed Drill",
        "badge": "PUZZLE SPEED DRILL",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 25,
        "marks": 25,
        "durationMin": 20,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "reasoning", "name": "Puzzles, Box & Circular Arrangements", "qCount": 25, "marks": 25}
        ]
    },
    {
        "id": "banking_english_drill",
        "commission": "banking",
        "type": "sectional",
        "title": "Banking English (Reading Comprehension & Cloze Test) Drill",
        "badge": "ENGLISH SPEED DRILL",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 30,
        "marks": 30,
        "durationMin": 20,
        "posMarks": 1.00,
        "negMarks": 0.25,
        "sections": [
            {"id": "english", "name": "Comprehension, Cloze Test & Error Spotting", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "banking_rbi_corridor_drill",
        "commission": "banking",
        "type": "sectional",
        "title": "RBI Monetary Policy & Priority Sector Lending (PSL) Specialist Drill",
        "badge": "RBI POLICY DRILL",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 20,
        "posMarks": 2.00,
        "negMarks": 0.50,
        "sections": [
            {"id": "ga_eco", "name": "Repo, SDF, MSF & Priority Sector Targets", "qCount": 25, "marks": 50}
        ]
    }
])


# --- 22 RAILWAYS PACKAGES ---
# 4 Exam Day
packages.extend([
    {
        "id": "rrb_ntpc_day_based_2026",
        "commission": "railways",
        "type": "exam_day",
        "title": "RRB NTPC CBT-1 Exam Day Based Mock (100 Qs / 90 Mins)",
        "badge": "RRB NTPC CBT-1",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence & Reasoning", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_group_d_day_based_2026",
        "commission": "railways",
        "type": "exam_day",
        "title": "RRB Group D Exam Day Live Simulator (100 Qs / 90 Mins)",
        "badge": "RRB GROUP D",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_sci", "name": "General Science", "qCount": 25, "marks": 25},
            {"id": "quants", "name": "Mathematics", "qCount": 25, "marks": 25},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30},
            {"id": "ga", "name": "Current Affairs & GK", "qCount": 20, "marks": 20}
        ]
    },
    {
        "id": "rrb_alp_cbt1_day_based_2026",
        "commission": "railways",
        "type": "exam_day",
        "title": "RRB ALP (Assistant Loco Pilot) CBT-1 Exam Day Mock",
        "badge": "RRB ALP CBT-1",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 75,
        "marks": 75,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "quants", "name": "Mathematics", "qCount": 20, "marks": 20},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 25},
            {"id": "ga_sci", "name": "General Science", "qCount": 20, "marks": 20},
            {"id": "ga", "name": "General Awareness", "qCount": 10, "marks": 10}
        ]
    },
    {
        "id": "rrb_ntpc_cbt2_day_based_2026",
        "commission": "railways",
        "type": "exam_day",
        "title": "RRB NTPC CBT-2 Level 5/6 Exam Day Benchmark Paper",
        "badge": "RRB NTPC CBT-2",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30}
        ]
    }
])

# 8 Full Mocks
packages.extend([
    {
        "id": "rrb_ntpc_cbt1_mock",
        "commission": "railways",
        "type": "full",
        "title": "RRB NTPC CBT-1 All India Benchmark Mock Test 1",
        "badge": "RAILWAYS RRB",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence & Reasoning", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_ntpc_cbt1_mock2",
        "commission": "railways",
        "type": "full",
        "title": "RRB NTPC CBT-1 All India Benchmark Mock Test 2",
        "badge": "RAILWAYS RRB",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence & Reasoning", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_ntpc_cbt1_mock3",
        "commission": "railways",
        "type": "full",
        "title": "RRB NTPC CBT-1 All India Benchmark Mock Test 3",
        "badge": "RAILWAYS RRB",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence & Reasoning", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_ntpc_cbt2_mock1",
        "commission": "railways",
        "type": "full",
        "title": "RRB NTPC CBT-2 All India Full Length Mock Test 1",
        "badge": "RAILWAYS RRB",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence & Reasoning", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_group_d_mock1",
        "commission": "railways",
        "type": "full",
        "title": "RRB Group D All India Live Mock Test 1",
        "badge": "RRB GROUP D",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_sci", "name": "General Science", "qCount": 25, "marks": 25},
            {"id": "quants", "name": "Mathematics", "qCount": 25, "marks": 25},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30},
            {"id": "ga", "name": "Current Affairs & GK", "qCount": 20, "marks": 20}
        ]
    },
    {
        "id": "rrb_group_d_mock2",
        "commission": "railways",
        "type": "full",
        "title": "RRB Group D All India Live Mock Test 2",
        "badge": "RRB GROUP D",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_sci", "name": "General Science", "qCount": 25, "marks": 25},
            {"id": "quants", "name": "Mathematics", "qCount": 25, "marks": 25},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30},
            {"id": "ga", "name": "Current Affairs & GK", "qCount": 20, "marks": 20}
        ]
    },
    {
        "id": "rrb_alp_cbt1_full_mock",
        "commission": "railways",
        "type": "full",
        "title": "RRB ALP (Assistant Loco Pilot) CBT-1 Full Mock Test",
        "badge": "RRB ALP CBT-1",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 75,
        "marks": 75,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "quants", "name": "Mathematics", "qCount": 20, "marks": 20},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 25},
            {"id": "ga_sci", "name": "General Science", "qCount": 20, "marks": 20},
            {"id": "ga", "name": "General Awareness", "qCount": 10, "marks": 10}
        ]
    },
    {
        "id": "rrb_technician_mock",
        "commission": "railways",
        "type": "full",
        "title": "RRB Technician Grade-III All India Mock Test",
        "badge": "RRB TECHNICIAN",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_sci", "name": "General Science & Basic Physics", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30}
        ]
    }
])

# 5 Official PYQs
packages.extend([
    {
        "id": "rrb_ntpc_pyq_shift1",
        "commission": "railways",
        "type": "pyq",
        "title": "RRB NTPC CBT-1 Official Shift Solved PYQ Paper (Shift 1)",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_ntpc_pyq_shift2",
        "commission": "railways",
        "type": "pyq",
        "title": "RRB NTPC CBT-1 Official Shift Solved PYQ Paper (Shift 2)",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "General Awareness", "qCount": 40, "marks": 40},
            {"id": "quants", "name": "Mathematics", "qCount": 30, "marks": 30},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_group_d_pyq_official",
        "commission": "railways",
        "type": "pyq",
        "title": "RRB Group D Official Shift Solved PYQ Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 90,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_sci", "name": "General Science", "qCount": 25, "marks": 25},
            {"id": "quants", "name": "Mathematics", "qCount": 25, "marks": 25},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 30, "marks": 30},
            {"id": "ga", "name": "Current Affairs", "qCount": 20, "marks": 20}
        ]
    },
    {
        "id": "rrb_alp_pyq_official",
        "commission": "railways",
        "type": "pyq",
        "title": "RRB ALP CBT-1 Official Shift Solved PYQ Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 75,
        "marks": 75,
        "durationMin": 60,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "quants", "name": "Mathematics", "qCount": 20, "marks": 20},
            {"id": "reasoning", "name": "General Intelligence", "qCount": 25, "marks": 25},
            {"id": "ga_sci", "name": "General Science", "qCount": 20, "marks": 20},
            {"id": "ga", "name": "General Awareness", "qCount": 10, "marks": 10}
        ]
    },
    {
        "id": "rrb_ntpc_polity_pyq_mock",
        "commission": "railways",
        "type": "pyq",
        "title": "RRB NTPC Indian Polity & Constitution Official PYQ Test",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 25,
        "marks": 25,
        "durationMin": 20,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_polity", "name": "Constitution & Local Governance", "qCount": 25, "marks": 25}
        ]
    }
])

# 5 Sectional Drills
packages.extend([
    {
        "id": "rrb_general_science_drill",
        "commission": "railways",
        "type": "sectional",
        "title": "RRB General Science (Physics, Chemistry & Biology) Rapid 30-Q Drill",
        "badge": "SCIENCE DRILL",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 30,
        "marks": 30,
        "durationMin": 20,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_sci", "name": "Physics, Chemistry & Biology PYQs", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_maths_speed_drill",
        "commission": "railways",
        "type": "sectional",
        "title": "RRB Mathematics (Arithmetic & Fast Calculation) Booster Drill",
        "badge": "MATHS SPEED DRILL",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 30,
        "marks": 30,
        "durationMin": 25,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "quants", "name": "Arithmetic & Numerical Speed Hacks", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_reasoning_drill",
        "commission": "railways",
        "type": "sectional",
        "title": "RRB General Intelligence (Analogy, Series & Direction) Drill",
        "badge": "REASONING DRILL",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 30,
        "marks": 30,
        "durationMin": 20,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "reasoning", "name": "Series, Analogy & Venn Diagrams", "qCount": 30, "marks": 30}
        ]
    },
    {
        "id": "rrb_railway_gk_drill",
        "commission": "railways",
        "type": "sectional",
        "title": "Indian Railways Static GK, Zones & Tech Facts Drill",
        "badge": "RAILWAY GK DRILL",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 25,
        "marks": 25,
        "durationMin": 15,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_static", "name": "Railway History, Zones & Modern Rolling Stock", "qCount": 25, "marks": 25}
        ]
    },
    {
        "id": "rrb_ca_budget_drill",
        "commission": "railways",
        "type": "sectional",
        "title": "RRB Current Affairs & Railway Union Budget Capsule Drill",
        "badge": "BUDGET & CA DRILL",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 25,
        "marks": 25,
        "durationMin": 15,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga", "name": "Union Budget 2026-27 & Rail Capex Outlay", "qCount": 25, "marks": 25}
        ]
    }
])


# --- 22 UPSC & DEFENCE PACKAGES ---
# 4 Exam Day
packages.extend([
    {
        "id": "upsc_cse_day_based_2026",
        "commission": "upsc",
        "type": "exam_day",
        "title": "UPSC CSE Prelims 2026 GS Paper-1 Exam Day Simulation",
        "badge": "UPSC CSE GS-1",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_polity", "name": "Polity & Governance", "qCount": 25, "marks": 50},
            {"id": "ga_eco", "name": "Economy & Social Development", "qCount": 25, "marks": 50},
            {"id": "ga_env", "name": "Environment & Ecology", "qCount": 25, "marks": 50},
            {"id": "ga_ca", "name": "Science, Tech & Current Events", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_csat_day_based_2026",
        "commission": "upsc",
        "type": "exam_day",
        "title": "UPSC CSE Prelims CSAT Paper-2 Exam Day Speed Simulator (80 Qs)",
        "badge": "UPSC CSAT",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 80,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.50,
        "negMarks": 0.83,
        "sections": [
            {"id": "english", "name": "Reading Comprehension", "qCount": 30, "marks": 75},
            {"id": "reasoning", "name": "Logical Reasoning & Analytical Ability", "qCount": 25, "marks": 62.5},
            {"id": "quants", "name": "Basic Numeracy & Data Interpretation", "qCount": 25, "marks": 62.5}
        ]
    },
    {
        "id": "upsc_cds_day_based_2026",
        "commission": "upsc",
        "type": "exam_day",
        "title": "UPSC CDS-I Examination GAT Exam Day Live Test",
        "badge": "UPSC CDS",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 120,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "english", "name": "English Language", "qCount": 50, "marks": 50},
            {"id": "ga", "name": "General Knowledge & Science", "qCount": 50, "marks": 50}
        ]
    },
    {
        "id": "upsc_nda_day_based_2026",
        "commission": "upsc",
        "type": "exam_day",
        "title": "UPSC NDA & NA General Ability Test (GAT) Exam Day Mock",
        "badge": "UPSC NDA",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 120,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "english", "name": "English", "qCount": 50, "marks": 50},
            {"id": "ga_sci", "name": "General Science & Physics", "qCount": 25, "marks": 25},
            {"id": "ga", "name": "History, Geography & GK", "qCount": 25, "marks": 25}
        ]
    }
])

# 8 Full Mocks
packages.extend([
    {
        "id": "upsc_cse_gs1_mock",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC CSE Prelims 2026 GS Paper-1 All India Mock 1",
        "badge": "UPSC CSE GS-1",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_polity", "name": "Polity & Constitution", "qCount": 25, "marks": 50},
            {"id": "ga_eco", "name": "Economy & Development", "qCount": 25, "marks": 50},
            {"id": "ga_env", "name": "Environment & Geography", "qCount": 25, "marks": 50},
            {"id": "ga_ca", "name": "Science & Current Affairs", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_cse_gs1_mock2",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC CSE Prelims 2026 GS Paper-1 All India Mock 2",
        "badge": "UPSC CSE GS-1",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_polity", "name": "Polity & Constitution", "qCount": 25, "marks": 50},
            {"id": "ga_eco", "name": "Economy & Development", "qCount": 25, "marks": 50},
            {"id": "ga_env", "name": "Environment & Geography", "qCount": 25, "marks": 50},
            {"id": "ga_ca", "name": "Science & Current Affairs", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_cse_gs1_mock3",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC CSE Prelims 2026 GS Paper-1 All India Mock 3",
        "badge": "UPSC CSE GS-1",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_polity", "name": "Polity & Constitution", "qCount": 25, "marks": 50},
            {"id": "ga_eco", "name": "Economy & Development", "qCount": 25, "marks": 50},
            {"id": "ga_env", "name": "Environment & Geography", "qCount": 25, "marks": 50},
            {"id": "ga_ca", "name": "Science & Current Affairs", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_csat_full_mock1",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC CSE Prelims CSAT Paper-2 All India Mock Test 1",
        "badge": "UPSC CSAT",
        "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
        "qCount": 80,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.50,
        "negMarks": 0.83,
        "sections": [
            {"id": "english", "name": "Reading Comprehension", "qCount": 30, "marks": 75},
            {"id": "reasoning", "name": "Logical Reasoning & Analytical Ability", "qCount": 25, "marks": 62.5},
            {"id": "quants", "name": "Basic Numeracy & Data Interpretation", "qCount": 25, "marks": 62.5}
        ]
    },
    {
        "id": "upsc_cds_maths_mock",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC CDS Elementary Mathematics Full Length Mock Test",
        "badge": "UPSC CDS MATHS",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 120,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "quants", "name": "Arithmetic, Algebra & Trigonometry", "qCount": 50, "marks": 50},
            {"id": "quants", "name": "Geometry, Mensuration & Statistics", "qCount": 50, "marks": 50}
        ]
    },
    {
        "id": "upsc_cds_gk_mock",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC CDS General Knowledge & Current Affairs Full Mock",
        "badge": "UPSC CDS GK",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 120,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "ga_sci", "name": "General Science (Physics, Chem, Bio)", "qCount": 40, "marks": 40},
            {"id": "ga_polity", "name": "Indian Polity & History", "qCount": 35, "marks": 35},
            {"id": "ga_ca", "name": "Geography & Defence Affairs", "qCount": 25, "marks": 25}
        ]
    },
    {
        "id": "upsc_nda_gat_full_mock",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC NDA Mathematics & GAT Full Length Mock Test",
        "badge": "UPSC NDA",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 120,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "english", "name": "English Vocabulary & Grammar", "qCount": 50, "marks": 50},
            {"id": "ga_sci", "name": "Physics & Chemistry", "qCount": 30, "marks": 30},
            {"id": "ga", "name": "History, Geography & Current Events", "qCount": 20, "marks": 20}
        ]
    },
    {
        "id": "upsc_capf_paper1_mock",
        "commission": "upsc",
        "type": "full",
        "title": "UPSC CAPF (Assistant Commandants) Paper-1 General Ability Mock",
        "badge": "UPSC CAPF AC",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 100,
        "marks": 250,
        "durationMin": 120,
        "posMarks": 2.50,
        "negMarks": 0.83,
        "sections": [
            {"id": "ga_polity", "name": "Indian Polity & Economy", "qCount": 30, "marks": 75},
            {"id": "ga_sci", "name": "General Science & Tech", "qCount": 25, "marks": 62.5},
            {"id": "ga_ca", "name": "History, Geography & Security Affairs", "qCount": 25, "marks": 62.5},
            {"id": "quants", "name": "General Mental Ability", "qCount": 20, "marks": 50}
        ]
    }
])

# 5 Official PYQs
packages.extend([
    {
        "id": "upsc_cse_pyq_2025",
        "commission": "upsc",
        "type": "pyq",
        "title": "UPSC CSE Prelims 2025 GS-1 Official Solved Question Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_polity", "name": "Polity & Constitution", "qCount": 25, "marks": 50},
            {"id": "ga_eco", "name": "Economy & Development", "qCount": 25, "marks": 50},
            {"id": "ga_env", "name": "Environment & Geography", "qCount": 25, "marks": 50},
            {"id": "ga_ca", "name": "Science & Current Affairs", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_cse_pyq_2024",
        "commission": "upsc",
        "type": "pyq",
        "title": "UPSC CSE Prelims 2024 GS-1 Official Solved Question Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_polity", "name": "Polity & Constitution", "qCount": 25, "marks": 50},
            {"id": "ga_eco", "name": "Economy & Development", "qCount": 25, "marks": 50},
            {"id": "ga_env", "name": "Environment & Geography", "qCount": 25, "marks": 50},
            {"id": "ga_ca", "name": "Science & Current Affairs", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_csat_pyq_2025",
        "commission": "upsc",
        "type": "pyq",
        "title": "UPSC CSE Prelims 2025 CSAT Official Solved Paper with Explanations",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 80,
        "marks": 200,
        "durationMin": 120,
        "posMarks": 2.50,
        "negMarks": 0.83,
        "sections": [
            {"id": "english", "name": "Comprehension Passages", "qCount": 30, "marks": 75},
            {"id": "reasoning", "name": "Logical Reasoning & Syllogisms", "qCount": 25, "marks": 62.5},
            {"id": "quants", "name": "Quant & Permutations-Combinations", "qCount": 25, "marks": 62.5}
        ]
    },
    {
        "id": "upsc_cds_nda_gat",
        "commission": "upsc",
        "type": "pyq",
        "title": "UPSC CDS / NDA General Ability Test (GAT) Mock",
        "badge": "DEFENCE CDS/NDA",
        "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 120,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "english", "name": "English", "qCount": 50, "marks": 50},
            {"id": "ga", "name": "General Knowledge", "qCount": 50, "marks": 50}
        ]
    },
    {
        "id": "upsc_nda_pyq_official",
        "commission": "upsc",
        "type": "pyq",
        "title": "UPSC NDA GAT Official Shift Solved PYQ Paper",
        "badge": "OFFICIAL PYQ",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 100,
        "marks": 100,
        "durationMin": 120,
        "posMarks": 1.00,
        "negMarks": 0.33,
        "sections": [
            {"id": "english", "name": "English Grammar & Vocab", "qCount": 50, "marks": 50},
            {"id": "ga_sci", "name": "General Science & Physics", "qCount": 25, "marks": 25},
            {"id": "ga", "name": "Social Studies & Current Affairs", "qCount": 25, "marks": 25}
        ]
    }
])

# 5 Sectional Drills
packages.extend([
    {
        "id": "upsc_polity_constitution_drill",
        "commission": "upsc",
        "type": "sectional",
        "title": "UPSC Indian Polity & Constitution (Articles 1-395 & Judgments) Drill",
        "badge": "POLITY SPECIALIST",
        "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 30,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_polity", "name": "Articles 1-395, Basic Structure & Judgments", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_economy_budget_drill",
        "commission": "upsc",
        "type": "sectional",
        "title": "UPSC Economy, Monetary Policy & 16th Finance Commission Drill",
        "badge": "ECONOMY DRILL",
        "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 30,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_eco", "name": "Inflation Targeting, Devolution & FRBM Act", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_env_biodiversity_drill",
        "commission": "upsc",
        "type": "sectional",
        "title": "UPSC Environment, Ecology & IUCN Red List Species Drill",
        "badge": "ENVIRONMENT DRILL",
        "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 30,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_env", "name": "IUCN Species, Protected Areas & Climate Accords", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_history_culture_drill",
        "commission": "upsc",
        "type": "sectional",
        "title": "UPSC Modern History & Indian Temple Architecture Drill",
        "badge": "ART & CULTURE DRILL",
        "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 30,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_arch", "name": "Mauryan Art, Temple Styles & Freedom Movement", "qCount": 25, "marks": 50}
        ]
    },
    {
        "id": "upsc_sci_tech_ai_drill",
        "commission": "upsc",
        "type": "sectional",
        "title": "UPSC Science & Tech, AI Mission & Space Exploration Drill",
        "badge": "SCI-TECH DRILL",
        "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
        "qCount": 25,
        "marks": 50,
        "durationMin": 30,
        "posMarks": 2.00,
        "negMarks": 0.66,
        "sections": [
            {"id": "ga_ca", "name": "IndiaAI, Gaganyaan, Semiconductor & DPI", "qCount": 25, "marks": 50}
        ]
    }
])

print(f"Total Packages Configured: {len(packages)}")
counts = {}
for p in packages:
    counts[p['commission']] = counts.get(p['commission'], 0) + 1
print("Commission breakdown:", counts)

# Format packages as JS
packages_json = json.dumps(packages, indent=2)

# Replace TEST_PACKAGES in page-quiz.php
pkg_pattern = re.compile(r'const TEST_PACKAGES = \[.*?\];', re.DOTALL)
new_test_packages_js = f"const TEST_PACKAGES = {packages_json};"
orig_updated = pkg_pattern.sub(new_test_packages_js, orig, count=1)

with open("scratch/page_quiz_pkg_replaced.php", "w", encoding="utf-8") as f:
    f.write(orig_updated)

print("Saved scratch/page_quiz_pkg_replaced.php successfully.")
