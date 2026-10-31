"""
TheHindu.Club — Unified Multi-Platform Publisher
==================================================
Dispatches publishing requests to either WordPress REST API or Blogger API
based on the PUBLISH_PLATFORM configuration setting.

Ensures zero friction when switching platforms or maintaining dual publishing.
"""

import sys
from typing import List, Optional, Dict, Any

from config import PUBLISH_PLATFORM


def publish(
    title: str,
    content: str,
    categories: Optional[List[str]] = None,
    tags: Optional[List[str]] = None,
    labels: Optional[List[str]] = None,
    is_draft: bool = False,
    featured_media_id: Optional[int] = None,
    **kwargs,
) -> Dict[str, Any]:
    """Publish to the configured platform (WordPress or Blogger)."""

    # If caller used 'labels' (Blogger style), map to categories
    if labels and not categories:
        categories = labels

    if PUBLISH_PLATFORM == "wordpress":
        print("[PUBLISHER] Target Platform: WordPress (Hostinger REST API)")
        from wp_publisher import publish_post as wp_publish
        return wp_publish(
            title=title,
            content=content,
            categories=categories,
            tags=tags,
            is_draft=is_draft,
            featured_media_id=featured_media_id,
            meta=kwargs.get("meta"),
            status=kwargs.get("status"),
            date=kwargs.get("date"),
            excerpt=kwargs.get("excerpt"),
        )
    else:
        print("[PUBLISHER] Target Platform: Google Blogger API")
        from blogger_auth import publish_post as blogger_publish
        combined_labels = []
        if categories:
            combined_labels.extend(categories)
        if tags:
            combined_labels.extend(tags)
        if labels:
            combined_labels.extend(labels)
        # Deduplicate while preserving order
        final_labels = list(dict.fromkeys(combined_labels)) if combined_labels else None
        return blogger_publish(
            title=title,
            content=content,
            labels=final_labels,
            is_draft=is_draft,
        )


if __name__ == "__main__":
    print(f"Current publishing platform configured: {PUBLISH_PLATFORM.upper()}")
