<?php
/**
 * Template Name: Civil Services Exam Glossary - The Hindu Club
 *
 * Comprehensive bilingual (English & Hindi) examination glossary covering Constitutional Law,
 * Polity & Governance, Macroeconomics, and Environment & Ecology for UPSC CSE, State PSCs & SSC.
 * Includes Schema.org DefinedTermSet structured data and official statutory citations.
 *
 * @package TheHinduClub
 * @version 2.4.0
 */

// Authoritative curated examination terms
$glossary_terms = array(
    array(
        'id'          => 'judicial-review',
        'term_en'     => 'Judicial Review',
        'term_hi'     => 'न्यायिक समीक्षा',
        'category'    => 'Constitutional Law',
        'cat_slug'    => 'constitution',
        'def_en'      => 'The inherent power of constitutional courts (Supreme Court and High Courts) to examine the validity of legislative enactments and executive actions against constitutional provisions.',
        'def_hi'      => 'सर्वोच्च न्यायालय एवं उच्च न्यायालयों की वह शक्ति जिसके द्वारा वे संसद या विधानमंडलों द्वारा बनाए गए कानूनों और प्रशासनिक नीतियों की संवैधानिकता की समीक्षा करते हैं।',
        'citation'    => 'Constitution of India, Articles 13, 32 & 226',
        'source'      => 'https://legislative.gov.in/constitution-of-india/',
        'source_name' => 'Ministry of Law and Justice (legislative.gov.in)'
    ),
    array(
        'id'          => 'doctrine-of-basic-structure',
        'term_en'     => 'Doctrine of Basic Structure',
        'term_hi'     => 'मूल संरचना का सिद्धांत',
        'category'    => 'Constitutional Law',
        'cat_slug'    => 'constitution',
        'def_en'      => 'A judicial principle establishing that Parliament has wide amending powers under Article 368, but cannot alter, destroy, or emasculate the core foundation and ideals of the Constitution.',
        'def_hi'      => 'न्यायिक सिद्धांत जिसके तहत संसद को अनुच्छेद 368 के अंतर्गत संविधान संशोधन की व्यापक शक्ति है, किंतु वह संविधान के बुनियादी ढांचे और मूल दर्शन को नष्ट नहीं कर सकती।',
        'citation'    => 'Kesavananda Bharati v. State of Kerala (1973) 4 SCC 225',
        'source'      => 'https://main.sci.gov.in/',
        'source_name' => 'Supreme Court of India (sci.gov.in)'
    ),
    array(
        'id'          => 'habeas-corpus',
        'term_en'     => 'Writ of Habeas Corpus',
        'term_hi'     => 'बंदी प्रत्यक्षीकरण रिट',
        'category'    => 'Constitutional Law',
        'cat_slug'    => 'constitution',
        'def_en'      => 'A prerogative constitutional writ commanding an authority or person detaining another to produce the body of the prisoner before the court to test the legal justification of detention.',
        'def_hi'      => 'एक संवैधानिक रिट जो किसी बंदी को न्यायालय के समक्ष व्यक्तिगत रूप से प्रस्तुत करने का आदेश देती है ताकि उसकी गिरफ्तारी अथवा हिरासत की वैधता की निष्पक्ष जांच की जा सके।',
        'citation'    => 'Constitution of India, Articles 32 and 226',
        'source'      => 'https://legislative.gov.in/constitution-of-india/',
        'source_name' => 'Legislative Department (legislative.gov.in)'
    ),
    array(
        'id'          => 'money-bill',
        'term_en'     => 'Money Bill',
        'term_hi'     => 'धन विधेयक',
        'category'    => 'Constitutional Law',
        'cat_slug'    => 'constitution',
        'def_en'      => 'A legislative bill certified by the Speaker containing exclusively provisions dealing with the imposition or regulation of taxes, Union borrowing, or appropriations from the Consolidated Fund of India.',
        'def_hi'      => 'लोकसभा अध्यक्ष द्वारा प्रमाणित ऐसा विधेयक जिसमें केवल कराधान लगाने, समाप्त करने, सरकार द्वारा ऋण लेने या भारत की संचित निधि से धन निकालने संबंधी प्रावधान होते हैं।',
        'citation'    => 'Constitution of India, Article 110',
        'source'      => 'https://sansad.in/ls',
        'source_name' => 'Lok Sabha Secretariat (sansad.in)'
    ),
    array(
        'id'          => 'ordinance-making-power',
        'term_en'     => 'Ordinance Making Power',
        'term_hi'     => 'अध्यादेश निर्माण शक्ति',
        'category'    => 'Constitutional Law',
        'cat_slug'    => 'constitution',
        'def_en'      => 'Extraordinary executive power enabling the President or Governors to promulgate temporary legislation having the force of an Act when both Houses of Parliament or Legislature are not in session.',
        'def_hi'      => 'संसद अथवा विधानमंडल के सत्र में न होने की स्थिति में राष्ट्रपति (अनु. 123) अथवा राज्यपाल (अनु. 213) द्वारा तत्काल विधि बनाने की असाधारण कार्यकारी शक्ति।',
        'citation'    => 'Constitution of India, Articles 123 & 213',
        'source'      => 'https://legislative.gov.in/constitution-of-india/',
        'source_name' => 'Constitution of India (legislative.gov.in)'
    ),
    array(
        'id'          => 'cooperative-federalism',
        'term_en'     => 'Cooperative Federalism',
        'term_hi'     => 'सहकारी संघवाद',
        'category'    => 'Constitutional Law',
        'cat_slug'    => 'constitution',
        'def_en'      => 'A governance framework wherein the Union and State governments operate in horizontal partnership and dialogue to resolve common national challenges rather than in hierarchical antagonism.',
        'def_hi'      => 'प्रशासनिक मॉडल जिसमें केंद्र और राज्य सरकारें परस्पर प्रतिद्वंद्विता के स्थान पर संवाद, सहयोग और समन्वय के जरिए राष्ट्रीय लक्ष्यों को प्राप्त करती हैं।',
        'citation'    => 'Inter-State Council Mandate, Article 263',
        'source'      => 'https://interstatecouncil.gov.in/',
        'source_name' => 'Inter-State Council Secretariat (interstatecouncil.gov.in)'
    ),
    array(
        'id'          => 'model-code-of-conduct',
        'term_en'     => 'Model Code of Conduct (MCC)',
        'term_hi'     => 'आदर्श आचार संहिता',
        'category'    => 'Polity & Governance',
        'cat_slug'    => 'polity',
        'def_en'      => 'A set of operational standards consensus-formulated by the Election Commission of India to regulate the conduct of political parties and candidates from the announcement of election schedule until results.',
        'def_hi'      => 'निर्वाचन आयोग द्वारा चुनावों की घोषणा से परिणाम आने तक राजनीतिक दलों और उम्मीदवारों के आचरण, भाषणों और सरकारी संसाधनों के दुरुपयोग को रोकने हेतु लागू नियमावली।',
        'citation'    => 'ECI Guidelines under Article 324',
        'source'      => 'https://eci.gov.in/mcc/',
        'source_name' => 'Election Commission of India (eci.gov.in)'
    ),
    array(
        'id'          => 'zero-hour',
        'term_en'     => 'Zero Hour',
        'term_hi'     => 'शून्य काल',
        'category'    => 'Polity & Governance',
        'cat_slug'    => 'polity',
        'def_en'      => 'An uncodified Indian parliamentary innovation beginning at 12:00 noon immediately following Question Hour, allowing Members to raise urgent public importance matters without a 10-day notice.',
        'def_hi'      => 'भारतीय संसदीय प्रक्रिया का अनूठा नवाचार जो प्रश्नकाल के ठीक बाद दोपहर 12 बजे शुरू होता है, जिसमें सांसद बिना पूर्व सूचना के अविलंबनीय जनहित के मुद्दे उठाते हैं।',
        'citation'    => 'Rules of Procedure and Conduct of Business in Lok Sabha',
        'source'      => 'https://sansad.in/ls',
        'source_name' => 'Parliament of India (sansad.in)'
    ),
    array(
        'id'          => 'anti-defection-law',
        'term_en'     => 'Anti-Defection Law',
        'term_hi'     => 'दलबदल विरोधी कानून',
        'category'    => 'Polity & Governance',
        'cat_slug'    => 'polity',
        'def_en'      => 'Constitutional provisions added via the 52nd Amendment (1985) disqualifying elected legislators who voluntarily give up party membership or vote contrary to party whip directions.',
        'def_hi'      => '52वें संविधान संशोधन (1985) द्वारा 10वीं अनुसूची के रूप में जोड़ा गया कानून जो पार्टी व्हिप के विरुद्ध मतदान करने या स्वेच्छा से दल त्यागने पर विधायकों/सांसदों को अयोग्य ठहराता है।',
        'citation'    => 'Tenth Schedule, Constitution of India',
        'source'      => 'https://legislative.gov.in/constitution-of-india/',
        'source_name' => 'Ministry of Law and Justice (legislative.gov.in)'
    ),
    array(
        'id'          => 'comptroller-and-auditor-general',
        'term_en'     => 'Comptroller and Auditor General (CAG)',
        'term_hi'     => 'भारत के नियंत्रक एवं महालेखापरीक्षक',
        'category'    => 'Polity & Governance',
        'cat_slug'    => 'polity',
        'def_en'      => 'An independent constitutional authority under Article 148 acting as guardian of the public purse, responsible for auditing all receipts and expenditures of the Union and State governments.',
        'def_hi'      => 'अनुच्छेद 148 के तहत स्वतंत्र संवैधानिक संस्था जो लोक वित्त का संरक्षक है तथा केंद्र व राज्य सरकारों के समस्त वित्तीय लेन-देन एवं उपक्रमों का वैधानिक अंकेक्षण करती है।',
        'citation'    => 'Constitution of India, Articles 148–151',
        'source'      => 'https://cag.gov.in/',
        'source_name' => 'CAG of India (cag.gov.in)'
    ),
    array(
        'id'          => 'public-accounts-committee',
        'term_en'     => 'Public Accounts Committee (PAC)',
        'term_hi'     => 'लोक लेखा समिति',
        'category'    => 'Polity & Governance',
        'cat_slug'    => 'polity',
        'def_en'      => 'A parliamentary financial committee composed of 22 Members (15 Lok Sabha, 7 Rajya Sabha) chaired customarily by an Opposition leader, tasked with scrutinizing annual CAG audit reports.',
        'def_hi'      => 'संसद की वित्तीय समिति जिसमें 22 सदस्य (15 लोकसभा + 7 राज्यसभा) होते हैं, जो सरकारी खर्चों की नियमितता और कैग की वार्षिक लेखापरीक्षा रिपोर्ट की गहन समीक्षा करती है।',
        'citation'    => 'Lok Sabha Rules of Procedure, Rule 308',
        'source'      => 'https://sansad.in/ls',
        'source_name' => 'Lok Sabha Committee Branch (sansad.in)'
    ),
    array(
        'id'          => 'fiscal-deficit',
        'term_en'     => 'Fiscal Deficit',
        'term_hi'     => 'राजकोषीय घाटा',
        'category'    => 'Macroeconomics & Finance',
        'cat_slug'    => 'economy',
        'def_en'      => 'The shortfall in a government’s total non-debt receipts relative to its total expenditure, indicating the aggregate net borrowing requirement of the government from domestic and external markets.',
        'def_hi'      => 'सरकार के कुल व्यय और उसकी कुल गैर-ऋण प्राप्तियों के बीच का अंतर, जो यह दर्शाता है कि अपनी योजनाओं को पूरा करने हेतु सरकार को बाजार से कितना कर्ज लेना पड़ेगा।',
        'citation'    => 'Union Budget Documents, Fiscal Policy Statements',
        'source'      => 'https://dea.gov.in/',
        'source_name' => 'Department of Economic Affairs (dea.gov.in)'
    ),
    array(
        'id'          => 'headline-vs-core-inflation',
        'term_en'     => 'Headline vs. Core Inflation',
        'term_hi'     => 'मुख्य मुद्रास्फीति बनाम कोर मुद्रास्फीति',
        'category'    => 'Macroeconomics & Finance',
        'cat_slug'    => 'economy',
        'def_en'      => 'Headline inflation measures the comprehensive Consumer Price Index (CPI) basket, while core inflation strips out transient, volatile food and energy price shocks to reflect underlying trend inflation.',
        'def_hi'      => 'मुख्य मुद्रास्फीति सभी वस्तुओं एवं सेवाओं (खाद्य व ईंधन सहित) के मूल्य परिवर्तनों को मापती है, जबकि कोर मुद्रास्फीति अत्यधिक उतार-चढ़ाव वाले भोजन व ईंधन को अलग रखकर दीर्घकालिक मूल्य प्रवृत्ति बताती है।',
        'citation'    => 'Reserve Bank of India Monetary Policy Framework',
        'source'      => 'https://rbi.org.in/',
        'source_name' => 'Reserve Bank of India (rbi.org.in)'
    ),
    array(
        'id'          => 'monetary-policy-committee',
        'term_en'     => 'Monetary Policy Committee (MPC)',
        'term_hi'     => 'मौद्रिक नीति समिति',
        'category'    => 'Macroeconomics & Finance',
        'cat_slug'    => 'economy',
        'def_en'      => 'A 6-member statutory committee under the RBI Act (comprising 3 RBI members and 3 external experts) responsible for determining the policy repo rate to hit India’s 4% (+/-2%) inflation target.',
        'def_hi'      => 'आरबीआई अधिनियम के तहत गठित 6 सदस्यीय वैधानिक समिति जो देश में 4% (+/-2%) मुद्रास्फीति लक्ष्य को हासिल करने के लिए बेंचमार्क नीतिगत रेपो दर का निर्धारण करती है।',
        'citation'    => 'Reserve Bank of India Act 1934, Section 45ZB',
        'source'      => 'https://rbi.org.in/',
        'source_name' => 'RBI Monetary Policy Framework (rbi.org.in)'
    ),
    array(
        'id'          => 'capital-adequacy-ratio',
        'term_en'     => 'Capital Adequacy Ratio (CAR / CRAR)',
        'term_hi'     => 'पूंजी पर्याप्तता अनुपात',
        'category'    => 'Macroeconomics & Finance',
        'cat_slug'    => 'economy',
        'def_en'      => 'The metric measuring a bank’s available core capital expressed as a percentage of its risk-weighted assets, mandated by banking regulators under Basel III accords to absorb unforeseen losses.',
        'def_hi'      => 'बैंक की उपलब्ध पूंजी और उसकी जोखिम-भारित संपत्तियों का अनुपात, जो बेसल-III मानदंडों के तहत यह सुनिश्चित करता है कि बैंक अप्रत्याशित वित्तीय संकट और घाटे को झेलने में सक्षम है।',
        'citation'    => 'Basel III Norms, RBI Master Direction on Capital Adequacy',
        'source'      => 'https://rbi.org.in/',
        'source_name' => 'Reserve Bank of India Banking Regulations (rbi.org.in)'
    ),
    array(
        'id'          => 'current-account-deficit',
        'term_en'     => 'Current Account Deficit (CAD)',
        'term_hi'     => 'चालू खाता घाटा',
        'category'    => 'Macroeconomics & Finance',
        'cat_slug'    => 'economy',
        'def_en'      => 'A macroeconomic indicator recording the negative net balance when a nation’s total import value of goods, services, and net transfers exceeds the total export earnings over a given period.',
        'def_hi'      => 'भुगतान संतुलन का एक प्रमुख घटक जो तब उत्पन्न होता है जब किसी देश द्वारा आयातित वस्तुओं, सेवाओं और हस्तांतरण का कुल मूल्य उसके कुल निर्यात से अधिक हो जाता है।',
        'citation'    => 'Balance of Payments Manual, Reserve Bank of India',
        'source'      => 'https://rbi.org.in/',
        'source_name' => 'RBI Bulletin (rbi.org.in)'
    ),
    array(
        'id'          => 'frbm-act',
        'term_en'     => 'FRBM Act (Fiscal Responsibility and Budget Management)',
        'term_hi'     => 'राजकोषीय उत्तरदायित्व एवं बजट प्रबंधन अधिनियम',
        'category'    => 'Macroeconomics & Finance',
        'cat_slug'    => 'economy',
        'def_en'      => 'An institutional statute enacted in 2003 mandating statutory ceilings on fiscal deficit and public debt to ensure inter-generational equity and macroeconomic financial stability.',
        'def_hi'      => 'वर्ष 2003 में लागू कानून जिसका उद्देश्य सरकारी खर्च में वित्तीय अनुशासन लाना, राजकोषीय घाटे को नियंत्रित करना और सार्वजनिक ऋण को जीडीपी के एक निश्चित अनुपात तक सीमित रखना है।',
        'citation'    => 'FRBM Act 2003 (Act No. 39 of 2003)',
        'source'      => 'https://dea.gov.in/',
        'source_name' => 'Ministry of Finance (dea.gov.in)'
    ),
    array(
        'id'          => 'biodiversity-hotspot',
        'term_en'     => 'Biodiversity Hotspot',
        'term_hi'     => 'जैव विविधता हॉटस्पॉट',
        'category'    => 'Environment & Ecology',
        'cat_slug'    => 'environment',
        'def_en'      => 'A biogeographic region featuring at least 1,500 endemic vascular plant species that has lost 70% or more of its primary native habitat (India hosts 4: Western Ghats, Himalayas, Indo-Burma, Sundaland).',
        'def_hi'      => 'ऐसा जैव-भौगोलिक क्षेत्र जहां कम से कम 1500 स्थानिक वनस्पतियों की प्रजातियां पाई जाती हों और जो अपने मूल प्राकृतिक आवास का 70% या अधिक हिस्सा मानवीय गतिविधियों के कारण खो चुका हो।',
        'citation'    => 'Conservation International / MoEFCC Biodiversity Guidelines',
        'source'      => 'https://moef.gov.in/',
        'source_name' => 'Ministry of Environment, Forest and Climate Change (moef.gov.in)'
    ),
    array(
        'id'          => 'nationally-determined-contributions',
        'term_en'     => 'Nationally Determined Contributions (NDCs)',
        'term_hi'     => 'राष्ट्रीय स्तर पर निर्धारित योगदान',
        'category'    => 'Environment & Ecology',
        'cat_slug'    => 'environment',
        'def_en'      => 'Non-binding national climate pledges submitted every 5 years under Article 4 of the Paris Agreement outlining national targets for greenhouse gas emission intensity reduction and renewable energy adoption.',
        'def_hi'      => 'पेरिस जलवायु समझौते के तहत प्रत्येक देश द्वारा स्वेच्छा से घोषित राष्ट्रीय कार्ययोजनाएं, जिनमें कार्बन उत्सर्जन तीव्रता घटाने और गैर-जीवाश्म ऊर्जा क्षमता बढ़ाने के लक्ष्य शामिल हैं।',
        'citation'    => 'UNFCCC Paris Agreement & India Updated NDC (2022)',
        'source'      => 'https://unfccc.int/',
        'source_name' => 'UN Framework Convention on Climate Change (unfccc.int)'
    ),
    array(
        'id'          => 'carbon-credit',
        'term_en'     => 'Carbon Credit (Certified Emission Reduction)',
        'term_hi'     => 'कार्बन क्रेडिट',
        'category'    => 'Environment & Ecology',
        'cat_slug'    => 'environment',
        'def_en'      => 'A verifiable, tradable environmental commodity equivalent to the prevention, reduction, or sequestration of one metric tonne of carbon dioxide equivalent (tCO2e) greenhouse gases.',
        'def_hi'      => 'एक व्यापार योग्य प्रमाणपत्र जो वायुमंडल में एक मीट्रिक टन कार्बन डाइऑक्साइड या समतुल्य ग्रीनहाउस गैस के उत्सर्जन में कमी या अवशोषण को प्रमाणित करता है।',
        'citation'    => 'Bureau of Energy Efficiency (BEE) Carbon Credit Trading Scheme',
        'source'      => 'https://beeindia.gov.in/',
        'source_name' => 'Bureau of Energy Efficiency (beeindia.gov.in)'
    ),
    array(
        'id'          => 'biosphere-reserve',
        'term_en'     => 'Biosphere Reserve',
        'term_hi'     => 'बायोस्फीयर रिजर्व (जैवमंडल आरक्षित क्षेत्र)',
        'category'    => 'Environment & Ecology',
        'cat_slug'    => 'environment',
        'def_en'      => 'An internationally recognized conservation area divided into Core, Buffer, and Transition zones to reconcile biodiversity preservation with sustainable economic livelihoods under UNESCO’s MAB Programme.',
        'def_hi'      => 'यूनेस्को के मानव और जैवमंडल (MAB) कार्यक्रम के अंतर्गत कोर, बफर और संक्रमण क्षेत्रों में विभाजित संरक्षित भू-पारिस्थितिकी तंत्र जो संरक्षण के साथ स्थानीय विकास को बढ़ावा देता है।',
        'citation'    => 'UNESCO Man and the Biosphere (MAB) Programme / MoEFCC',
        'source'      => 'https://moef.gov.in/',
        'source_name' => 'MoEFCC Conservation Division (moef.gov.in)'
    ),
    array(
        'id'          => 'eutrophication',
        'term_en'     => 'Eutrophication',
        'term_hi'     => 'सुपोषण',
        'category'    => 'Environment & Ecology',
        'cat_slug'    => 'environment',
        'def_en'      => 'The biological aging of an aquatic ecosystem triggered by artificial nutrient enrichment (nitrates and phosphates), resulting in excessive algal blooms and severe dissolved oxygen depletion (hypoxia).',
        'def_hi'      => 'जल निकायों में कृषि अपवाह या अपशिष्ट जल के कारण नाइट्रोजन और फास्फोरस की अत्यधिक वृद्धि जिससे शैवाल का विस्फोट होता है और पानी में घुलित ऑक्सीजन समाप्त हो जाती है।',
        'citation'    => 'Central Pollution Control Board (CPCB) Aquatic Quality Standards',
        'source'      => 'https://cpcb.nic.in/',
        'source_name' => 'Central Pollution Control Board (cpcb.nic.in)'
    ),
    array(
        'id'          => 'ramsar-wetland',
        'term_en'     => 'Ramsar Wetland of International Importance',
        'term_hi'     => 'रामसर आर्द्रभूमि स्थल',
        'category'    => 'Environment & Ecology',
        'cat_slug'    => 'environment',
        'def_en'      => 'A designated wetland recognized under the 1971 Ramsar Convention for its representative, rare, or unique ecological character in supporting endangered biodiversity and waterbird habitats.',
        'def_hi'      => 'वर्ष 1971 के रामसर अभिसमय के तहत अंतरराष्ट्रीय महत्व के रूप में सूचीबद्ध आर्द्रभूमि जो दुर्लभ पारिस्थितिक महत्व एवं प्रवासी पक्षियों के आवास हेतु संरक्षित की जाती है।',
        'citation'    => 'Ramsar Convention on Wetlands / MoEFCC National Wetland Strategy',
        'source'      => 'https://moef.gov.in/',
        'source_name' => 'Ministry of Environment, Forest & Climate Change (moef.gov.in)'
    )
);

// Prepare Schema.org DefinedTermSet JSON-LD structured data
$glossary_url = esc_url(home_url('/glossary/'));
$defined_terms_json = array();

foreach ($glossary_terms as $t) {
    $defined_terms_json[] = array(
        '@type'              => 'DefinedTerm',
        '@id'                => $glossary_url . '#' . $t['id'],
        'name'               => $t['term_en'],
        'alternateName'      => $t['term_hi'],
        'termCode'           => $t['id'],
        'description'        => $t['def_en'] . ' — ' . $t['def_hi'],
        'url'                => $glossary_url . '#' . $t['id'],
        'inDefinedTermSet'   => $glossary_url . '#termset'
    );
}

$term_set_schema = array(
    '@context'       => 'https://schema.org',
    '@type'          => 'DefinedTermSet',
    '@id'            => $glossary_url . '#termset',
    'name'           => 'Civil Services Examination Glossary of Constitutional, Economic, Polity & Environmental Terms',
    'description'    => 'Authoritative civil services examination glossary providing bilingual English and Hindi definitions with statutory and institutional citations for UPSC CSE, State PSC, and SSC candidates.',
    'url'            => $glossary_url,
    'hasDefinedTerm' => $defined_terms_json
);

get_header(); ?>

<!-- DefinedTermSet Structured Data -->
<script type="application/ld+json">
<?php echo wp_json_encode($term_set_schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
</script>

<main class="max-w-6xl w-full mx-auto px-2.5 sm:px-4 py-6 sm:py-8 flex-1 space-y-8 font-sans" id="main-content">
  
  <!-- Breadcrumbs -->
  <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 font-mono" aria-label="Breadcrumb">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-ashoka-800 dark:hover:text-amber-400 transition">Home</a>
    <span>/</span>
    <span class="text-slate-800 dark:text-slate-200 font-semibold" aria-current="page">Glossary</span>
  </nav>

  <!-- Hero Header -->
  <section class="text-center space-y-4 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-300 px-3.5 py-1 rounded-full text-[11px] sm:text-xs font-mono font-bold max-w-full flex-wrap justify-center text-center">
      <span>📖 Authoritative Competitive Examination Lexicon</span>
    </div>
    
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif break-words">
      UPSC &amp; Civil Services Examination Glossary
    </h1>
    
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      High-yield constitutional, governance, economic, and environmental concepts synthesized for UPSC CSE (Prelims &amp; Mains GS I–IV), State PSCs, and SSC examinations. Each term features verified English definitions, accurate Devanagari Hindi translations, and official statutory citations.
    </p>

    <!-- Interactive Search & Filtering Controls -->
    <div class="pt-2 max-w-2xl mx-auto space-y-4">
      <div class="relative">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </span>
        <input 
          type="text" 
          id="glossarySearchInput" 
          placeholder="Search by term (e.g. Judicial Review, Inflation, Basic Structure)..." 
          class="w-full pl-10 pr-4 py-2.5 bg-white dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-ashoka-700 dark:focus:ring-sky-500 shadow-sm"
          oninput="handleGlossarySearch(this.value)"
          aria-label="Filter glossary terms"
        />
      </div>

      <!-- Category Filter Pills -->
      <div class="flex flex-wrap items-center justify-center gap-2 text-xs font-medium" role="tablist">
        <button 
          onclick="filterCategory('all', this)" 
          class="glossary-tab-btn active px-3 py-1.5 rounded-lg border border-ashoka-800 bg-ashoka-900 text-white dark:border-night-border transition"
          data-category="all">
          All Terms (<?php echo count($glossary_terms); ?>)
        </button>
        <button 
          onclick="filterCategory('constitution', this)" 
          class="glossary-tab-btn px-3 py-1.5 rounded-lg border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 transition"
          data-category="constitution">
          Constitutional Law (6)
        </button>
        <button 
          onclick="filterCategory('polity', this)" 
          class="glossary-tab-btn px-3 py-1.5 rounded-lg border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 transition"
          data-category="polity">
          Polity &amp; Governance (5)
        </button>
        <button 
          onclick="filterCategory('economy', this)" 
          class="glossary-tab-btn px-3 py-1.5 rounded-lg border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 transition"
          data-category="economy">
          Macroeconomics (6)
        </button>
        <button 
          onclick="filterCategory('environment', this)" 
          class="glossary-tab-btn px-3 py-1.5 rounded-lg border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 transition"
          data-category="environment">
          Environment &amp; Ecology (6)
        </button>
      </div>
    </div>
  </section>

  <!-- Glossary Cards Grid -->
  <section class="space-y-4" aria-label="Glossary Definitions">
    <div id="glossaryGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <?php foreach ($glossary_terms as $term) : ?>
      <article 
        id="<?php echo esc_attr($term['id']); ?>" 
        data-cat="<?php echo esc_attr($term['cat_slug']); ?>" 
        data-title="<?php echo esc_attr(strtolower($term['term_en'] . ' ' . $term['term_hi'])); ?>"
        class="glossary-card bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between space-y-4">
        
        <div class="space-y-2.5">
          <div class="flex items-center justify-between gap-2">
            <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold 
              <?php 
                if ($term['cat_slug'] === 'constitution') echo 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800';
                elseif ($term['cat_slug'] === 'polity') echo 'bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200 dark:border-purple-800';
                elseif ($term['cat_slug'] === 'economy') echo 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800';
                else echo 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800';
              ?>">
              <?php echo esc_html($term['category']); ?>
            </span>
            <span class="text-xs text-slate-400 font-mono">#<?php echo esc_html($term['id']); ?></span>
          </div>

          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white tracking-tight">
            <?php echo esc_html($term['term_en']); ?>
            <span class="block text-sm font-semibold text-amber-600 dark:text-amber-400 mt-0.5">
              <?php echo esc_html($term['term_hi']); ?>
            </span>
          </h2>

          <div class="space-y-2 pt-1 text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
            <p class="font-normal">
              <strong>Definition (EN):</strong> <?php echo esc_html($term['def_en']); ?>
            </p>
            <p class="font-normal text-slate-600 dark:text-slate-400 bg-slate-50 dark:bg-night-800/60 p-2.5 rounded-xl border border-slate-100 dark:border-night-border/40">
              <strong class="text-slate-700 dark:text-slate-300">परिभाषा (HI):</strong> <?php echo esc_html($term['def_hi']); ?>
            </p>
          </div>
        </div>

        <div class="pt-3 border-t border-slate-100 dark:border-night-border/80 flex flex-wrap items-center justify-between gap-2 text-xs font-mono">
          <span class="text-slate-500 dark:text-slate-400 truncate max-w-[200px] sm:max-w-xs" title="<?php echo esc_attr($term['citation']); ?>">
            📌 <?php echo esc_html($term['citation']); ?>
          </span>
          <a 
            href="<?php echo esc_url($term['source']); ?>" 
            target="_blank" 
            rel="noopener noreferrer" 
            class="inline-flex items-center gap-1 text-sky-600 hover:text-sky-500 dark:text-sky-400 hover:underline font-semibold"
            aria-label="Official source for <?php echo esc_attr($term['term_en']); ?>">
            <span>Source</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
          </a>
        </div>

      </article>
      <?php endforeach; ?>
    </div>

    <!-- Empty state for search filter -->
    <div id="noResultsState" class="hidden text-center py-12 space-y-3 bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6">
      <div class="text-3xl">🔍</div>
      <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">No matching terms found</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400">Try modifying your search or click "All Terms" to view the complete catalog.</p>
    </div>
  </section>

</main>

<script>
  let activeCategory = 'all';

  function filterCategory(cat, btn) {
    activeCategory = cat;
    
    // Update button styling
    document.querySelectorAll('.glossary-tab-btn').forEach(b => {
      b.classList.remove('bg-ashoka-900', 'text-white', 'border-ashoka-800');
      b.classList.add('bg-white', 'dark:bg-night-900', 'text-slate-700', 'dark:text-slate-300');
    });
    btn.classList.remove('bg-white', 'dark:bg-night-900', 'text-slate-700', 'dark:text-slate-300');
    btn.classList.add('bg-ashoka-900', 'text-white', 'border-ashoka-800');

    applyFilters();
  }

  function handleGlossarySearch(val) {
    applyFilters();
  }

  function applyFilters() {
    const query = (document.getElementById('glossarySearchInput')?.value || '').trim().toLowerCase();
    const cards = document.querySelectorAll('.glossary-card');
    let visibleCount = 0;

    cards.forEach(card => {
      const cardCat = card.getAttribute('data-cat');
      const cardTitle = card.getAttribute('data-title') || '';
      const cardText = card.innerText.toLowerCase();

      const matchesCat = (activeCategory === 'all' || cardCat === activeCategory);
      const matchesSearch = (!query || cardTitle.includes(query) || cardText.includes(query));

      if (matchesCat && matchesSearch) {
        card.style.display = 'flex';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    const noResults = document.getElementById('noResultsState');
    if (noResults) {
      if (visibleCount === 0) {
        noResults.classList.remove('hidden');
      } else {
        noResults.classList.add('hidden');
      }
    }
  }
</script>

<?php get_footer(); ?>
