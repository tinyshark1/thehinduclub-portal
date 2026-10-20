import zipfile
import xml.etree.ElementTree as ET
import os
import re
from datetime import datetime
import sys

sys.stdout.reconfigure(encoding='utf-8')

zip_path = r'C:\Users\Raj K Verma\Downloads\Blogger Backup\B.zip'
target_entry = 'Takeout/Blogger/Blogs/Government Exam Study Materials _ Top Resources for Railways, SSC, UPSC, CAPF, CDS, NDA, SSC GD, Ban/feed.atom'

if not os.path.exists(zip_path):
    print("Error: B.zip not found at", zip_path)
    sys.exit(1)

z = zipfile.ZipFile(zip_path)
data = z.read(target_entry)
root = ET.fromstring(data)

ns = {'atom': 'http://www.w3.org/2005/Atom', 'blogger': 'http://schemas.google.com/blogger/2018'}
entries = root.findall('atom:entry', ns)

print(f"Total raw entries: {len(entries)}")

def clean_slug(filename, title):
    if filename and filename.startswith('/'):
        # filename is like /2021/09/07-september-current-affair-daily.html
        base = os.path.basename(filename)
        slug = re.sub(r'\.html?$', '', base)
        return slug
    # fallback from title
    s = re.sub(r'[^a-zA-Z0-9\s-]', '', title).lower().strip()
    return re.sub(r'[\s-]+', '-', s)[:50]

posts = []
post_id_counter = 5000

for e in entries:
    st = e.find('blogger:status', ns)
    tp = e.find('blogger:type', ns)
    
    # Check if POST and LIVE
    is_post = (tp is not None and tp.text == 'POST')
    status = st.text if st is not None else 'LIVE'
    if not is_post or status != 'LIVE':
        continue
        
    title_el = e.find('atom:title', ns)
    title = title_el.text if (title_el is not None and title_el.text) else 'Untitled Post'
    
    content_el = e.find('atom:content', ns)
    content = content_el.text if (content_el is not None and content_el.text) else ''
    
    pub_el = e.find('atom:published', ns)
    pub_str = pub_el.text if pub_el is not None else ''
    
    fn_el = e.find('blogger:filename', ns)
    filename = fn_el.text if fn_el is not None else ''
    
    desc_el = e.find('blogger:metaDescription', ns)
    meta_desc = desc_el.text if desc_el is not None else ''
    
    cats = []
    for c in e.findall('atom:category', ns):
        term = c.attrib.get('term')
        if term and not term.startswith('http'):
            cats.append(term)
            
    # parse datetime
    # 2021-09-07T06:42:00.001Z
    try:
        clean_date = re.sub(r'\.[0-9]+Z$', 'Z', pub_str)
        dt = datetime.strptime(clean_date, "%Y-%m-%dT%H:%M:%SZ")
        post_date = dt.strftime("%Y-%m-%d %H:%M:%S")
        rfc_date = dt.strftime("%a, %d %b %Y %H:%M:%S +0000")
        year_str = dt.strftime("%Y")
        month_str = dt.strftime("%m")
    except Exception:
        post_date = "2022-01-01 00:00:00"
        rfc_date = "Sat, 01 Jan 2022 00:00:00 +0000"
        year_str = "2022"
        month_str = "01"

    slug = clean_slug(filename, title)
    
    post_id_counter += 1
    posts.append({
        'id': post_id_counter,
        'title': title,
        'content': content,
        'post_date': post_date,
        'rfc_date': rfc_date,
        'year': year_str,
        'month': month_str,
        'slug': slug,
        'filename': filename,
        'meta_desc': meta_desc,
        'categories': cats
    })

print(f"Parsed {len(posts)} LIVE published posts ready for migration.")

# Generate WordPress WXR XML
wxr = []
wxr.append('<?xml version="1.0" encoding="UTF-8" ?>')
wxr.append('<rss version="2.0"')
wxr.append('	xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/"')
wxr.append('	xmlns:content="http://purl.org/rss/1.0/modules/content/"')
wxr.append('	xmlns:wfw="http://wellformedweb.org/CommentAPI/"')
wxr.append('	xmlns:dc="http://purl.org/dc/elements/1.1/"')
wxr.append('	xmlns:wp="http://wordpress.org/export/1.2/"')
wxr.append('>')
wxr.append('<channel>')
wxr.append('	<title>The Hindu Club</title>')
wxr.append('	<link>https://thehindu.club</link>')
wxr.append('	<description>Daily UPSC Editorial Analysis, 5-Min Current Affairs &amp; Civil Service Tools</description>')
wxr.append('	<pubDate>Tue, 20 Oct 2026 12:00:00 +0000</pubDate>')
wxr.append('	<language>en-US</language>')
wxr.append('	<wp:wxr_version>1.2</wp:wxr_version>')
wxr.append('	<wp:base_site_url>https://thehindu.club</wp:base_site_url>')
wxr.append('	<wp:base_blog_url>https://thehindu.club</wp:base_blog_url>')
wxr.append('	<wp:author>')
wxr.append('		<wp:author_id>1</wp:author_id>')
wxr.append('		<wp:author_login>admin</wp:author_login>')
wxr.append('		<wp:author_email>editor@thehindu.club</wp:author_email>')
wxr.append('		<wp:author_display_name><![CDATA[The Hindu Club Editorial Board]]></wp:author_display_name>')
wxr.append('		<wp:author_first_name><![CDATA[The Hindu Club]]></wp:author_first_name>')
wxr.append('		<wp:author_last_name><![CDATA[Editorial Board]]></wp:author_last_name>')
wxr.append('	</wp:author>')

for p in posts:
    # URL in WordPress
    post_link = f"https://thehindu.club{p['filename']}" if p['filename'] else f"https://thehindu.club/{p['year']}/{p['month']}/{p['slug']}.html"
    wxr.append('	<item>')
    wxr.append(f"		<title><![CDATA[{p['title']}]]></title>")
    wxr.append(f"		<link>{post_link}</link>")
    wxr.append(f"		<pubDate>{p['rfc_date']}</pubDate>")
    wxr.append('		<dc:creator><![CDATA[admin]]></dc:creator>')
    wxr.append(f"		<content:encoded><![CDATA[{p['content']}]]></content:encoded>")
    wxr.append(f"		<excerpt:encoded><![CDATA[{p['meta_desc']}]]></excerpt:encoded>")
    wxr.append(f"		<wp:post_id>{p['id']}</wp:post_id>")
    wxr.append(f"		<wp:post_date><![CDATA[{p['post_date']}]]></wp:post_date>")
    wxr.append(f"		<wp:post_date_gmt><![CDATA[{p['post_date']}]]></wp:post_date_gmt>")
    wxr.append('		<wp:comment_status><![CDATA[open]]></wp:comment_status>')
    wxr.append('		<wp:ping_status><![CDATA[closed]]></wp:ping_status>')
    wxr.append(f"		<wp:post_name><![CDATA[{p['slug']}]]></wp:post_name>")
    wxr.append('		<wp:status><![CDATA[publish]]></wp:status>')
    wxr.append('		<wp:post_parent>0</wp:post_parent>')
    wxr.append('		<wp:menu_order>0</wp:menu_order>')
    wxr.append('		<wp:post_type><![CDATA[post]]></wp:post_type>')
    wxr.append('		<wp:post_password><![CDATA[]]></wp:post_password>')
    wxr.append('		<wp:is_sticky>0</wp:is_sticky>')
    
    for cat in p['categories']:
        cat_slug = re.sub(r'[^a-zA-Z0-9\s-]', '', cat).lower().strip().replace(' ', '-')
        wxr.append(f'		<category domain="category" nicename="{cat_slug}"><![CDATA[{cat}]]></category>')
        
    wxr.append('		<wp:postmeta>')
    wxr.append('			<wp:meta_key><![CDATA[_blogger_filename]]></wp:meta_key>')
    wxr.append(f"			<wp:meta_value><![CDATA[{p['filename']}]]></wp:meta_value>")
    wxr.append('		</wp:postmeta>')
    if p['meta_desc']:
        wxr.append('		<wp:postmeta>')
        wxr.append('			<wp:meta_key><![CDATA[_yoast_wpseo_metadesc]]></wp:meta_key>')
        wxr.append(f"			<wp:meta_value><![CDATA[{p['meta_desc']}]]></wp:meta_value>")
        wxr.append('		</wp:postmeta>')
    wxr.append('	</item>')

wxr.append('</channel>')
wxr.append('</rss>')

out_file = r'C:\Users\Raj K Verma\Downloads\TheHinduClub_Blogger_Migrated_Posts.xml'
with open(out_file, 'w', encoding='utf-8') as f:
    f.write('\n'.join(wxr))

print(f"SUCCESS: Generated {out_file} ({os.path.getsize(out_file):,} bytes) with {len(posts)} posts!")
