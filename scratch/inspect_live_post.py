import zipfile
import xml.etree.ElementTree as ET
import sys

sys.stdout.reconfigure(encoding='utf-8')

z = zipfile.ZipFile(r'C:\Users\Raj K Verma\Downloads\Blogger Backup\B.zip')
target = 'Takeout/Blogger/Blogs/Government Exam Study Materials _ Top Resources for Railways, SSC, UPSC, CAPF, CDS, NDA, SSC GD, Ban/feed.atom'
data = z.read(target)
root = ET.fromstring(data)
ns = {'atom': 'http://www.w3.org/2005/Atom', 'blogger': 'http://schemas.google.com/blogger/2018'}

entries = root.findall('atom:entry', ns)
for e in entries:
    st = e.find('blogger:status', ns)
    tp = e.find('blogger:type', ns)
    if tp is not None and tp.text == 'POST' and (st is None or st.text == 'LIVE'):
        print("=== LIVE POST FOUND ===")
        for child in e:
            tag = child.tag.split('}')[-1]
            if tag == 'content':
                print(f"  {tag}: (HTML content length: {len(child.text or '')} chars)")
            else:
                print(f"  {tag}: {child.attrib} | {child.text}")
        break
