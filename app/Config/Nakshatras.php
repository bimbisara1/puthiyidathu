<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Nakshatras Configuration
 *
 * Contains all 27 Hindu birth stars (Janma Nakshatras) with
 * Malayalam script and transliterated English names.
 */
class Nakshatras extends BaseConfig
{
    /**
     * All 27 Nakshatras with Malayalam (ml) and English (en) names.
     *
     * @var array<int, array{ml: string, en: string}>
     */
    public array $nakshatras = [
        ['ml' => 'അശ്വതി',       'en' => 'Ashwathi'],
        ['ml' => 'ഭരണി',         'en' => 'Bharani'],
        ['ml' => 'കാർത്തിക',     'en' => 'Karthika'],
        ['ml' => 'രോഹിണി',       'en' => 'Rohini'],
        ['ml' => 'മകയിരം',       'en' => 'Makayiram'],
        ['ml' => 'തിരുവാതിര',    'en' => 'Thiruvathira'],
        ['ml' => 'പുണർതം',       'en' => 'Punartham'],
        ['ml' => 'പൂയം',         'en' => 'Pooyam'],
        ['ml' => 'ആയില്യം',      'en' => 'Ayilyam'],
        ['ml' => 'മകം',          'en' => 'Makam'],
        ['ml' => 'പൂരം',         'en' => 'Pooram'],
        ['ml' => 'ഉത്രം',        'en' => 'Uthram'],
        ['ml' => 'അത്തം',        'en' => 'Atham'],
        ['ml' => 'ചിത്തിര',      'en' => 'Chithira'],
        ['ml' => 'ചോതി',         'en' => 'Chothi'],
        ['ml' => 'വിശാഖം',       'en' => 'Vishakham'],
        ['ml' => 'അനിഴം',        'en' => 'Anizham'],
        ['ml' => 'തൃക്കേട്ട',    'en' => 'Thrikketta'],
        ['ml' => 'മൂലം',         'en' => 'Moolam'],
        ['ml' => 'പൂരാടം',       'en' => 'Pooradam'],
        ['ml' => 'ഉത്രാടം',      'en' => 'Uthradam'],
        ['ml' => 'തിരുവോണം',     'en' => 'Thiruvonam'],
        ['ml' => 'അവിട്ടം',      'en' => 'Avittam'],
        ['ml' => 'ചതയം',         'en' => 'Chathayam'],
        ['ml' => 'പൂരുരുട്ടാതി', 'en' => 'Pooruruttathi'],
        ['ml' => 'ഉത്തൃട്ടാതി',  'en' => 'Uthrattathi'],
        ['ml' => 'രേവതി',        'en' => 'Revathi'],
    ];

    /**
     * Get all nakshatras as a flat associative array keyed by English name.
     * Useful for validation.
     *
     * @return array<string, string>
     */
    public function getEnglishList(): array
    {
        return array_column($this->nakshatras, 'en');
    }

    /**
     * Get nakshatra English name by Malayalam name.
     */
    public function getEnglishByMalayalam(string $ml): ?string
    {
        foreach ($this->nakshatras as $nakshatra) {
            if ($nakshatra['ml'] === $ml) {
                return $nakshatra['en'];
            }
        }
        return null;
    }

    /**
     * Get nakshatra Malayalam name by English name.
     */
    public function getMalayalamByEnglish(string $en): ?string
    {
        foreach ($this->nakshatras as $nakshatra) {
            if ($nakshatra['en'] === $en) {
                return $nakshatra['ml'];
            }
        }
        return null;
    }
}
