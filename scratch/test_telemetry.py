import re
import datetime

# Test vacancies from radar plugin
jobs_file = open('plugins/thehinduclub-recruitment-radar/thehinduclub-recruitment-radar.php', encoding='utf-8').read()
vacs = re.findall(r"'vacancies'\s*=>\s*'([^']+)'", jobs_file)
print("Vacancies found:", vacs)
total = sum(int(re.sub(r'[^0-9]', '', v)) for v in vacs if re.sub(r'[^0-9]', '', v))
print("Total vacancies sum:", total)

# Test dates
now = datetime.datetime.now()
print("Today's date:", now.strftime('%Y-%m-%d'))
# UPSC CSE 2026/2027
prelims_2027 = datetime.datetime(2027, 5, 23)
days_upsc = (prelims_2027 - now).days
print("Days to UPSC CSE Prelims 2027:", days_upsc)

# SSC CGL Tier-2 2026
ssc_tier2 = datetime.datetime(2026, 12, 18)
days_ssc = (ssc_tier2 - now).days
print("Days to SSC CGL Tier-2:", days_ssc)
