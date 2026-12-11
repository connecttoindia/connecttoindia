#!/usr/bin/env python3
"""Generate data/locations.php for the NDCF site.

State grouping comes from the old all-city.php filter groups, with two corrections found in the audit:
Budgam/Bandipur/Shopian were filed under Himachal Pradesh (they are in Jammu & Kashmir) and Leh Ladakh
is moved to its own Ladakh group. District values are AI-drafted from public geography and are flagged
in the audit for human confirmation; blank = unsure, not shown on the page.
"""
import json, sys, os
src = sys.argv[1]   # allcity_state.json
out = sys.argv[2]   # data/locations.php
state_of = json.load(open(src))
state_of.pop('leh-ladakh', None); state_of.pop('kullu-manali', None); state_of.pop('machhiwara-sahib', None); state_of.pop('yamunanagar', None); state_of['machhiwara'] = 'Punjab'; state_of['parwanoo'] = 'Himachal Pradesh'
state_of['yamuna-nagar'] = 'Haryana'
for k in ('budgam', 'bandipur', 'shopian'): state_of[k] = 'Jammu & Kashmir'
for k in ('leh', 'kargil', 'ladakh'): state_of[k] = 'Ladakh'
state_of['jammu'] = 'Jammu & Kashmir'; state_of['firozpur'] = 'Punjab'; state_of['moga'] = 'Punjab'
state_of['chandigarh'] = 'Chandigarh'
state_of['uttarakhand'] = 'Uttarakhand'; state_of['rajasthan'] = 'Rajasthan'; state_of['uttar-pradesh'] = 'Uttar Pradesh'
state_of['punjab'] = 'Punjab'; state_of['haryana'] = 'Haryana'; state_of['himachal-pradesh'] = 'Himachal Pradesh'
state_of['jammu-kashmir'] = 'Jammu & Kashmir'
state_of['dehradun'] = 'Uttarakhand'; state_of['hanumangarh'] = 'Rajasthan'; state_of['saharanpur'] = 'Uttar Pradesh'

HUBS = {'punjab', 'haryana', 'himachal-pradesh', 'jammu-kashmir', 'ladakh', 'chandigarh', 'uttarakhand', 'rajasthan', 'uttar-pradesh'}
NAMES = {
 'machhiwara': 'Machhiwara Sahib', 'tarn-taran': 'Tarn Taran Sahib', 'yamuna-nagar': 'Yamuna Nagar',
 'lahaul-and-spiti': 'Lahaul & Spiti', 'jammu-kashmir': 'Jammu & Kashmir', 'leh-ladakh': 'Leh Ladakh',
 'kullu-manali': 'Kullu Manali', 'sri-muktsar-sahib': 'Sri Muktsar Sahib', 'himachal-pradesh': 'Himachal Pradesh',
 'uttar-pradesh': 'Uttar Pradesh', 'ambala-cantt': 'Ambala Cantt', 'shaheed-bhagat-singh-nagar': 'Shaheed Bhagat Singh Nagar',
 'sultanpur-lodhi': 'Sultanpur Lodhi', 'dera-baba-nanak': 'Dera Baba Nanak', 'nihal-singh-wala': 'Nihal Singh Wala',
 'ranbir-singh-pura': 'Ranbir Singh Pura', 'mani-majra': 'Mani Majra', 'mauli-jagran': 'Mauli Jagran',
}
def d(names, district):
    return {n: district for n in names.split()}
D = {}
for names, dist in [
 ('ajnala baba-bakala majitha amritsar', 'Amritsar'), ('tarn-taran patti', 'Tarn Taran'),
 ('gurdaspur batala dera-baba-nanak dinanagar qadian fatehgarh-churian', 'Gurdaspur'), ('pathankot sujanpur', 'Pathankot'),
 ('jalandhar phillaur nakodar shahkot goraya noormehal kartarpur', 'Jalandhar'),
 ('kapurthala phagwara sultanpur-lodhi bholath', 'Kapurthala'), ('hoshiarpur dasuya mukerian garhshankar tanda', 'Hoshiarpur'),
 ('shaheed-bhagat-singh-nagar', 'Shaheed Bhagat Singh Nagar'), ('rupnagar chamkaur-sahib morinda', 'Rupnagar'),
 ('ludhiana jagraon raikot samrala khanna payal machhiwara doraha', 'Ludhiana'),
 ('mohali kharar dera-bassi zirakpur nayagaon', 'Mohali'), ('patiala nabha rajpura samana devigarh', 'Patiala'),
 ('fatehgarh-sahib sirhind amloh bassi-pathana khamano', 'Fatehgarh Sahib'),
 ('sangrur sunam dhuri lehragaga bhawanigarh longowal cheema dirba khanauri moonak', 'Sangrur'),
 ('malerkotla', 'Malerkotla'), ('barnala', 'Barnala'), ('mansa budhlada sardulgarh bhikhi', 'Mansa'),
 ('bathinda rampura-phul talwandi-sabo', 'Bathinda'), ('faridkot', 'Faridkot'), ('moga baghapurana nihal-singh-wala dharmkot', 'Moga'),
 ('fazilka abohar', 'Fazilka'), ('firozpur', 'Firozpur'), ('sri-muktsar-sahib malout', 'Sri Muktsar Sahib'),
 ('karnal gharaunda nilokheri indri assandh', 'Karnal'), ('faridabad', 'Faridabad'), ('bhiwani loharu', 'Bhiwani'), ('rohtak', 'Rohtak'),
 ('jhajjar', 'Jhajjar'), ('jind', 'Jind'), ('fatehabad', 'Fatehabad'), ('hisar', 'Hisar'), ('panipat samalkha', 'Panipat'),
 ('kaithal kalayat dhand siwan cheeka', 'Kaithal'), ('rewari', 'Rewari'), ('ambala ambala-cantt naraingarh barara mullana saha', 'Ambala'),
 ('sirsa', 'Sirsa'), ('kurukshetra thanesar shahabad pehowa ladwa pipli', 'Kurukshetra'), ('palwal', 'Palwal'), ('panchkula', 'Panchkula'),
 ('sonipat', 'Sonipat'), ('mahendragarh narnaul', 'Mahendragarh'), ('yamuna-nagar', 'Yamunanagar'), ('nuh', 'Nuh'), ('charkhi-dadri', 'Charkhi Dadri'),
 ('solan kasauli nalagarh baddi dharampur parwanoo', 'Solan'), ('bilaspur', 'Bilaspur'), ('hamirpur', 'Hamirpur'), ('kangra', 'Kangra'), ('una', 'Una'),
 ('chamba', 'Chamba'), ('mandi sundernagar', 'Mandi'), ('shimla theog chopal rohru rampur', 'Shimla'), ('kullu bhuntar kasol manali kullu-manali', 'Kullu'),
 ('kinnaur', 'Kinnaur'), ('sirmaur nahan', 'Sirmaur'), ('lahaul-and-spiti', 'Lahaul & Spiti'),
 ('samba vijaypur', 'Samba'), ('udhampur', 'Udhampur'), ('kathua hiranagar', 'Kathua'), ('kishtwar', 'Kishtwar'), ('doda', 'Doda'),
 ('rajouri nowshera', 'Rajouri'), ('reasi katra', 'Reasi'), ('ramban', 'Ramban'), ('poonch', 'Poonch'), ('jammu akhnoor ranbir-singh-pura', 'Jammu'),
 ('anantnag', 'Anantnag'), ('baramulla', 'Baramulla'), ('ganderbal', 'Ganderbal'), ('kupwara', 'Kupwara'), ('kulgam', 'Kulgam'),
 ('pulwama', 'Pulwama'), ('srinagar', 'Srinagar'), ('budgam', 'Budgam'), ('bandipur', 'Bandipora'), ('shopian', 'Shopian'),
 ('leh leh-ladakh', 'Leh'), ('kargil', 'Kargil'), ('dehradun', 'Dehradun'), ('hanumangarh', 'Hanumangarh'), ('saharanpur', 'Saharanpur'),
 ('chandigarh mani-majra mauli-jagran dhanas burail', 'Chandigarh'),
]: D.update(d(names, dist))
REGION = {}
for st, dists in {'Majha': 'Amritsar|Tarn Taran|Gurdaspur|Pathankot', 'Doaba': 'Jalandhar|Kapurthala|Hoshiarpur|Shaheed Bhagat Singh Nagar'}.items():
    for x in dists.split('|'): REGION[x] = st
# Locations in the Chandigarh - Panchkula - Solan belt around the Parwanoo centre.
NEAR = set('parwanoo solan kasauli nalagarh baddi dharampur panchkula chandigarh mani-majra mauli-jagran dhanas burail mohali kharar zirakpur dera-bassi nayagaon'.split())

# Approximate centre-of-town coordinates (lat, lon), AI-drafted from public geography; used only to
# state an approximate straight-line distance/direction to the Parwanoo centre. Flagged for review.
C = {}
for row in """
abohar 30.14 74.20|ajnala 31.84 74.76|amloh 30.61 76.23|amritsar 31.63 74.87|baba-bakala 31.46 75.28|baghapurana 30.77 75.10|banur 30.55 76.72|barnala 30.38 75.55|bassi-pathana 30.68 76.43|batala 31.82 75.20|bathinda 30.21 74.95|bhawanigarh 30.27 76.03|bhikhi 30.07 75.53|bholath 31.53 75.50|budhlada 29.93 75.56|chamkaur-sahib 30.90 76.41|cheema 30.25 75.70|dasuya 31.82 75.66|dera-baba-nanak 32.03 75.03|dera-bassi 30.59 76.84|devigarh 30.26 76.38|dhanas 30.72 76.78|dharmkot 30.95 75.18|dhuri 30.37 75.87|dinanagar 32.13 75.47|dirba 30.07 75.99|doraha 30.80 76.02|faridkot 30.67 74.76|fatehgarh-churian 31.86 74.95|fatehgarh-sahib 30.65 76.39|fazilka 30.40 74.03|firozpur 30.93 74.61|garhshankar 31.22 76.14|goraya 31.12 75.78|gurdaspur 32.04 75.40|hoshiarpur 31.53 75.91|jagraon 30.79 75.47|jalandhar 31.33 75.58|kapurthala 31.38 75.38|kartarpur 31.44 75.50|khamano 30.82 76.35|khanauri 29.86 75.89|khanna 30.70 76.22|kharar 30.75 76.65|kurali 30.83 76.57|lehragaga 30.23 75.82|longowal 30.22 75.69|ludhiana 30.90 75.85|machhiwara 30.91 76.20|majitha 31.76 74.96|malerkotla 30.53 75.88|malout 30.19 74.50|mansa 29.99 75.39|moga 30.82 75.17|mohali 30.70 76.72|moonak 29.80 75.88|morinda 30.79 76.50|mukerian 31.95 75.61|nabha 30.38 76.15|nakodar 31.13 75.48|nayagaon 30.77 76.78|nihal-singh-wala 30.60 75.28|noormehal 31.10 75.60|pathankot 32.27 75.65|patiala 30.34 76.39|patti 31.28 74.86|payal 30.64 76.05|phagwara 31.22 75.77|phillaur 31.02 75.79|qadian 31.82 75.38|raikot 30.65 75.60|rajpura 30.48 76.59|rampura-phul 30.27 75.24|rupnagar 30.97 76.53|samana 30.16 76.19|samrala 30.84 76.19|sangrur 30.25 75.84|sardulgarh 29.69 75.20|shaheed-bhagat-singh-nagar 31.12 76.12|shahkot 31.08 75.33|sirhind 30.64 76.38|sri-muktsar-sahib 30.47 74.51|sujanpur 32.31 75.60|sultanpur-lodhi 31.21 75.20|sunam 30.13 75.80|talwandi-sabo 29.99 75.08|tanda 31.66 75.70|tarn-taran 31.45 74.93|zirakpur 30.64 76.82|
ambala 30.38 76.78|ambala-cantt 30.35 76.82|assandh 29.52 76.60|barara 30.19 77.12|bhiwani 28.79 76.13|cheeka 29.93 76.20|charkhi-dadri 28.59 76.27|dhand 29.76 76.40|faridabad 28.41 77.31|fatehabad 29.51 75.45|gharaunda 29.54 76.97|hisar 29.15 75.72|indri 29.87 77.08|jhajjar 28.61 76.66|jind 29.32 76.31|kaithal 29.80 76.40|kalayat 29.80 76.12|karnal 29.69 76.99|kurukshetra 29.97 76.84|ladwa 29.99 77.05|loharu 28.45 75.81|mahendragarh 28.27 76.15|mullana 30.28 77.05|naraingarh 30.48 77.13|narnaul 28.04 76.11|nilokheri 29.84 76.93|nuh 28.11 77.00|palwal 28.14 77.33|panchkula 30.69 76.86|panipat 29.39 76.97|pehowa 29.98 76.58|pipli 29.99 76.88|rewari 28.19 76.62|rohtak 28.89 76.59|saha 30.31 77.01|samalkha 29.24 77.02|shahabad 30.17 76.87|siwan 29.88 76.33|sirsa 29.53 75.03|sonipat 28.99 77.02|thanesar 29.97 76.83|yamuna-nagar 30.13 77.29|
baddi 30.96 76.79|bhuntar 31.88 77.15|bilaspur 31.34 76.76|chamba 32.55 76.13|chopal 30.95 77.45|dharampur 30.89 77.01|hamirpur 31.69 76.52|kangra 32.10 76.27|kasauli 30.90 76.97|kasol 32.01 77.31|kinnaur 31.54 78.27|kullu 31.96 77.11|kullu-manali 32.10 77.18|lahaul-and-spiti 32.57 77.03|manali 32.24 77.19|mandi 31.71 76.93|nahan 30.56 77.30|nalagarh 31.04 76.72|parwanoo 30.84 76.96|rampur 31.45 77.63|rohru 31.20 77.75|shimla 31.10 77.17|sirmaur 30.56 77.30|solan 30.91 77.10|sundernagar 31.53 76.90|theog 31.12 77.35|una 31.47 76.27|
akhnoor 32.89 74.74|anantnag 33.73 75.15|bandipur 34.42 74.65|baramulla 34.20 74.34|budgam 34.01 74.72|doda 33.15 75.55|ganderbal 34.23 74.77|hiranagar 32.46 75.27|jammu 32.73 74.86|kathua 32.38 75.52|katra 32.99 74.93|kishtwar 33.31 75.77|kulgam 33.64 75.02|kupwara 34.52 74.26|nowshera 33.15 74.35|poonch 33.77 74.09|pulwama 33.88 74.92|rajouri 33.38 74.31|ramban 33.24 75.24|ranbir-singh-pura 32.62 74.72|reasi 33.08 74.84|samba 32.56 75.12|shopian 33.72 74.83|srinagar 34.08 74.80|udhampur 32.92 75.14|vijaypur 32.57 75.03|leh 34.16 77.58|leh-ladakh 34.16 77.58|kargil 34.56 76.13|chandigarh 30.73 76.78|mani-majra 30.72 76.83|mauli-jagran 30.72 76.84|burail 30.70 76.74|dehradun 30.32 78.03|hanumangarh 29.58 74.32|saharanpur 29.96 77.55
""".replace("\n","").split("|"):
    row=row.strip()
    if row:
        n,a,b=row.split(); C[n]=(float(a),float(b))

SLUGS = sorted(state_of)
UNSURE_DISTRICT = {'kurali', 'banur'}

def name_of(s): return NAMES.get(s, s.replace('-', ' ').title())
lines = ["<?php\n// GENERATED by build-tools/gen_locations.php - slug => [name, state, district, kind, region, near_centre, lat, lon]\nreturn ["]
for s in SLUGS:
    kind = 'hub' if s in HUBS else 'place'
    dist = '' if s in UNSURE_DISTRICT else ('' if kind == 'hub' else D.get(s, ''))
    if kind == 'place' and not dist and s not in UNSURE_DISTRICT: print('NO DISTRICT', s, file=sys.stderr)
    reg = REGION.get(dist, 'Malwa' if state_of[s] == 'Punjab' and dist and kind == 'place' else '')
    near = 1 if s in NEAR else 0
    q = lambda x: "'" + x.replace("\\", "\\\\").replace("'", "\\'") + "'"
    la, lo = C.get(s, (0, 0)) if kind == 'place' else (0, 0)
    if kind == 'place' and s not in C: print('NO COORDS', s, file=sys.stderr)
    lines.append(f"  {q(s)} => [{q(name_of(s))}, {q(state_of[s])}, {q(dist)}, {q(kind)}, {q(reg)}, {near}, {la}, {lo}],")
lines.append("];\n")
open(out, 'w').write("\n".join(lines))
print(len(SLUGS), 'locations')
