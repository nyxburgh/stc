<?php
// ============================================================
//  founder.php
// ============================================================
$page_title    = 'Founder';
require_once __DIR__ . '/includes/header.php';

// Load from DB
$page = get_page('founder');

$banner_title  = ($lang === 'ta' && !empty($page['title_ta'])) ? $page['title_ta'] : $page['title_en'];
$banner_sub    = ($lang === 'ta') ? 'முகப்பு / ' . (!empty($page['title_ta']) ? $page['title_ta'] : $page['title_en']) : 'Home / ' . $page['title_en'];
$sidebar_title = ($lang === 'ta' && !empty($page['title_ta'])) ? $page['title_ta'] : $page['title_en'];
$sidebar_img = !empty($page['image']) ? UPLOADS_URL . '/pages/' . $page['image'] : IMG_URL . '/img/senclg.jpg';

if ($page) {
    $content_en = $page['content_en'] ?: '';
    $content_ta = $page['content_ta'] ?: '';
} else {
    // Static fallback
    $content_en = '<p style="text-align:justify;">
        Senthamil College, Madurai was established by Madurai Tamil Sangam during the year 1957.
        The Madurai Tamil Sangam is a non-profit, educational, social, cultural and a research
        establishment founded by a Philanthropist-scholar Thiru.Pon.Pandithurai Thevar, a noble
        man of Royal Lineage. Thiru.Pon.Pandithurai Thevar, the Zamindar of Paalavanatham,
        donated rupees one lakh to the patriot V.O.Chidambaranar, one of the great freedom-fighters
        from Tamil Nadu, when he launched an Indian Merchantship against the British rule.
        This is in continuation of the philanthropic traits of the Sethupathi Dynasty.
        Thiru.Pon.Pandithurai Thevar was the son of Ponnusamy Thevar, the uncle of Thiru Baskara
        Sethupathi. Who sponsored for the visit of Swami Vivekanantha to America to take part in
        the International Religious Conference at Chicago. He was one of the nephews of the
        Sethupathis of Ramnad who were the rulers of Ramanathapuram.
        </p>
        <p style="text-align:justify;">
        The Madurai Tamil Sangam found its birth on the 14th day of September in the year 1901.
        To impart knowledge and strive for the awakening of interest in Tamil Language and Literature
        and about those aspects of which have the most immediate and enduring interest for the people
        of Tamil Nadu.
        </p>
        <p style="text-align:justify;">
        Till 2001, the Sangam functioned in the buildings donated by Thiru.Pon.Pandithurai Thevar.
        Under the patronage of the Sethupathis, the institution has grown into a centre for Tamil
        studies. In the early stage of its establishment, the Sangam provided free boarding and
        lodging to the students of Tamil language and literature. To disseminate widely the research
        findings of the Tamil Scholars, a Tamil Research Monthly Journal "Senthamil" was published
        ever since its inception on 7th of December 1902.
        </p>';
    $content_ta = '';
}

require_once __DIR__ . '/includes/inner_content.php';
require_once __DIR__ . '/includes/footer.php';
?>
