"""
TheHindu.Club — Universal Multi-Provider AI Engine
===================================================
Seamlessly connects to any major AI provider:
- DeepSeek (deepseek-chat, deepseek-reasoner)
- OpenAI ChatGPT (gpt-4o, gpt-4o-mini)
- Anthropic Claude (claude-3-5-sonnet, claude-3-5-haiku)
- Google Gemini (gemini-2.0-flash, gemini-1.5-flash)
- OpenRouter (any model, mini/nano/banana/open-source)
- Groq (ultra-fast Llama-3.3, DeepSeek R1 Distill)

Auto-detection: If AI_PROVIDER is 'auto', it uses whichever API key is configured!
"""

import os
import sys
import json
import requests
from typing import Optional, Tuple

from config import (
    AI_PROVIDER,
    AI_MODEL,
    GEMINI_API_KEY,
    DEEPSEEK_API_KEY,
    OPENAI_API_KEY,
    ANTHROPIC_API_KEY,
    OPENROUTER_API_KEY,
    GROQ_API_KEY,
)


def _detect_provider() -> Tuple[str, str]:
    """Determine the active AI provider and API key."""
    provider = (AI_PROVIDER or "auto").lower()

    if provider != "auto":
        keys = {
            "deepseek": DEEPSEEK_API_KEY,
            "openai": OPENAI_API_KEY,
            "chatgpt": OPENAI_API_KEY,
            "claude": ANTHROPIC_API_KEY,
            "anthropic": ANTHROPIC_API_KEY,
            "gemini": GEMINI_API_KEY,
            "google": GEMINI_API_KEY,
            "openrouter": OPENROUTER_API_KEY,
            "groq": GROQ_API_KEY,
        }
        return provider, keys.get(provider, "")

    # Auto-detection priority
    if DEEPSEEK_API_KEY and len(DEEPSEEK_API_KEY) > 10:
        return "deepseek", DEEPSEEK_API_KEY
    if OPENAI_API_KEY and len(OPENAI_API_KEY) > 10:
        return "openai", OPENAI_API_KEY
    if ANTHROPIC_API_KEY and len(ANTHROPIC_API_KEY) > 10:
        return "claude", ANTHROPIC_API_KEY
    if GEMINI_API_KEY and len(GEMINI_API_KEY) > 10 and "your_gemini" not in GEMINI_API_KEY:
        return "gemini", GEMINI_API_KEY
    if OPENROUTER_API_KEY and len(OPENROUTER_API_KEY) > 10:
        return "openrouter", OPENROUTER_API_KEY
    if GROQ_API_KEY and len(GROQ_API_KEY) > 10:
        return "groq", GROQ_API_KEY

    return "none", ""


def generate_text(prompt: str, system_prompt: str = "") -> str:
    """
    Generate text using the configured or auto-detected AI provider.
    Returns clean text/HTML content.
    """
    provider, api_key = _detect_provider()

    if provider == "none" or not api_key:
        raise ValueError(
            "❌ No AI API Key detected! Please configure at least one key in GitHub Secrets or .env:\n"
            "- DEEPSEEK_API_KEY\n"
            "- OPENAI_API_KEY (ChatGPT)\n"
            "- ANTHROPIC_API_KEY (Claude)\n"
            "- GEMINI_API_KEY\n"
            "- OPENROUTER_API_KEY\n"
            "- GROQ_API_KEY"
        )

    print(f"[AI ENGINE] Active Provider: {provider.upper()}")

    # 1. DEEPSEEK
    if provider == "deepseek":
        model = AI_MODEL if (AI_MODEL and AI_MODEL != "default") else "deepseek-chat"
        messages = []
        if system_prompt:
            messages.append({"role": "system", "content": system_prompt})
        messages.append({"role": "user", "content": prompt})

        resp = requests.post(
            "https://api.deepseek.com/chat/completions",
            headers={"Authorization": f"Bearer {api_key}", "Content-Type": "application/json"},
            json={"model": model, "messages": messages, "temperature": 0.7},
            timeout=90,
        )
        resp.raise_for_status()
        return resp.json()["choices"][0]["message"]["content"]

    # 2. OPENAI (ChatGPT)
    elif provider in ("openai", "chatgpt"):
        model = AI_MODEL if (AI_MODEL and AI_MODEL != "default") else "gpt-4o-mini"
        messages = []
        if system_prompt:
            messages.append({"role": "system", "content": system_prompt})
        messages.append({"role": "user", "content": prompt})

        resp = requests.post(
            "https://api.openai.com/v1/chat/completions",
            headers={"Authorization": f"Bearer {api_key}", "Content-Type": "application/json"},
            json={"model": model, "messages": messages, "temperature": 0.7},
            timeout=90,
        )
        resp.raise_for_status()
        return resp.json()["choices"][0]["message"]["content"]

    # 3. ANTHROPIC CLAUDE
    elif provider in ("claude", "anthropic"):
        model = AI_MODEL if (AI_MODEL and AI_MODEL != "default") else "claude-3-5-sonnet-20241022"
        payload = {
            "model": model,
            "max_tokens": 4096,
            "messages": [{"role": "user", "content": prompt}],
        }
        if system_prompt:
            payload["system"] = system_prompt

        resp = requests.post(
            "https://api.anthropic.com/v1/messages",
            headers={
                "x-api-key": api_key,
                "anthropic-version": "2023-06-01",
                "Content-Type": "application/json",
            },
            json=payload,
            timeout=90,
        )
        resp.raise_for_status()
        return resp.json()["content"][0]["text"]

    # 4. GOOGLE GEMINI
    elif provider in ("gemini", "google"):
        model = AI_MODEL if (AI_MODEL and AI_MODEL != "default") else "gemini-2.0-flash"
        try:
            import google.generativeai as genai
            genai.configure(api_key=api_key)
            gen_model = genai.GenerativeModel(model)
            full_prompt = f"{system_prompt}\n\n{prompt}" if system_prompt else prompt
            response = gen_model.generate_content(full_prompt)
            return response.text
        except Exception:
            # REST Fallback
            url = f"https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent?key={api_key}"
            payload = {"contents": [{"parts": [{"text": f"{system_prompt}\n\n{prompt}" if system_prompt else prompt}]}]}
            resp = requests.post(url, json=payload, timeout=90)
            resp.raise_for_status()
            return resp.json()["candidates"][0]["content"]["parts"][0]["text"]

    # 5. OPENROUTER (DeepSeek, Claude, Llama, Mini/Nano via OpenRouter)
    elif provider == "openrouter":
        model = AI_MODEL if (AI_MODEL and AI_MODEL != "default") else "deepseek/deepseek-r1:free"
        messages = []
        if system_prompt:
            messages.append({"role": "system", "content": system_prompt})
        messages.append({"role": "user", "content": prompt})

        headers = {
            "Authorization": f"Bearer {api_key}",
            "Content-Type": "application/json",
            "HTTP-Referer": "https://thehindu.club",
            "X-Title": "The Hindu Club Automation",
        }

        resp = requests.post(
            "https://openrouter.ai/api/v1/chat/completions",
            headers=headers,
            json={"model": model, "messages": messages},
            timeout=90,
        )

        # If paid model failed due to lack of credits (402 Payment Required), retry with free models
        if resp.status_code == 402:
            print(f"[AI ENGINE] ⚠️ OpenRouter returned 402 for '{model}'. Retrying with free model 'deepseek/deepseek-r1:free'...")
            resp = requests.post(
                "https://openrouter.ai/api/v1/chat/completions",
                headers=headers,
                json={"model": "deepseek/deepseek-r1:free", "messages": messages},
                timeout=90,
            )

        # If OpenRouter still fails and Gemini key exists, fall back to Google Gemini
        if resp.status_code != 200 and GEMINI_API_KEY:
            print(f"[AI ENGINE] ⚠️ OpenRouter failed ({resp.status_code}). Automatically falling back to Google Gemini...")
            try:
                import google.generativeai as genai
                genai.configure(api_key=GEMINI_API_KEY)
                gen_model = genai.GenerativeModel("gemini-2.0-flash")
                full_prompt = f"{system_prompt}\n\n{prompt}" if system_prompt else prompt
                response = gen_model.generate_content(full_prompt)
                return response.text
            except Exception as gemini_err:
                print(f"[AI ENGINE] Gemini fallback error: {gemini_err}")

        resp.raise_for_status()
        return resp.json()["choices"][0]["message"]["content"]

    # 6. GROQ (Ultra-fast Llama 3.3 / DeepSeek R1 Distill)
    elif provider == "groq":
        model = AI_MODEL or "llama-3.3-70b-versatile"
        messages = []
        if system_prompt:
            messages.append({"role": "system", "content": system_prompt})
        messages.append({"role": "user", "content": prompt})

        resp = requests.post(
            "https://api.groq.com/openai/v1/chat/completions",
            headers={"Authorization": f"Bearer {api_key}", "Content-Type": "application/json"},
            json={"model": model, "messages": messages},
            timeout=90,
        )
        resp.raise_for_status()
        return resp.json()["choices"][0]["message"]["content"]

    raise ValueError(f"Unsupported AI Provider: {provider}")
