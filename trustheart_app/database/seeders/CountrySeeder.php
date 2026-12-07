<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Idempotent 200+ country seed (F-SEED-001…030). Packed rows:
 * ISO2|Name EN|ISO3|Dial|Currency|Locale|Timezone|Region|Sub-region
 */
class CountrySeeder extends Seeder
{
    public const ROWS = 'AD|Andorra|AND|376|EUR|en|Europe/Andorra|Europe|Southern Europe
AE|United Arab Emirates|ARE|971|AED|en|Asia/Dubai|MENA|Western Asia
AF|Afghanistan|AFG|93|AFN|en|Asia/Kabul|Asia|Southern Asia
AG|Antigua and Barbuda|ATG|1|XCD|en|America/Antigua|North America|Caribbean
AI|Anguilla|AIA|1|XCD|en|America/Anguilla|North America|Caribbean
AL|Albania|ALB|355|ALL|en|Europe/Tirane|Europe|Southern Europe
AM|Armenia|ARM|374|AMD|en|Asia/Yerevan|Asia|Western Asia
AO|Angola|AGO|244|AOA|en|Africa/Luanda|Africa|Middle Africa
AR|Argentina|ARG|54|ARS|en|America/Argentina/Buenos_Aires|Latin America|South America
AS|American Samoa|ASM|1|USD|en|Pacific/Pago_Pago|Oceania|Polynesia
AT|Austria|AUT|43|EUR|en|Europe/Vienna|Europe|Western Europe
AU|Australia|AUS|61|AUD|en|Australia/Sydney|Oceania|Australia and New Zealand
AW|Aruba|ABW|297|AWG|en|America/Aruba|North America|Caribbean
AZ|Azerbaijan|AZE|994|AZN|en|Asia/Baku|Asia|Western Asia
BA|Bosnia and Herzegovina|BIH|387|BAM|en|Europe/Sarajevo|Europe|Southern Europe
BB|Barbados|BRB|1|BBD|en|America/Barbados|North America|Caribbean
BD|Bangladesh|BGD|880|BDT|en|Asia/Dhaka|Asia|Southern Asia
BE|Belgium|BEL|32|EUR|en|Europe/Brussels|Europe|Western Europe
BF|Burkina Faso|BFA|226|XOF|en|Africa/Ouagadougou|Africa|Western Africa
BG|Bulgaria|BGR|359|BGN|en|Europe/Sofia|Europe|Eastern Europe
BH|Bahrain|BHR|973|BHD|ar|Asia/Bahrain|MENA|Western Asia
BI|Burundi|BDI|257|BIF|en|Africa/Bujumbura|Africa|Eastern Africa
BJ|Benin|BEN|229|XOF|en|Africa/Porto-Novo|Africa|Western Africa
BM|Bermuda|BMU|1|BMD|en|Atlantic/Bermuda|North America|Northern America
BN|Brunei|BRN|673|BND|en|Asia/Brunei|Asia|South-Eastern Asia
BO|Bolivia|BOL|591|BOB|en|America/La_Paz|Latin America|South America
BQ|Caribbean Netherlands|BES|599|USD|en|America/Kralendijk|North America|Caribbean
BR|Brazil|BRA|55|BRL|en|America/Sao_Paulo|Latin America|South America
BS|Bahamas|BHS|1|BSD|en|America/Nassau|North America|Caribbean
BT|Bhutan|BTN|975|BTN|en|Asia/Thimphu|Asia|Southern Asia
BW|Botswana|BWA|267|BWP|en|Africa/Gaborone|Africa|Southern Africa
BY|Belarus|BLR|375|BYN|en|Europe/Minsk|Europe|Eastern Europe
BZ|Belize|BLZ|501|BZD|en|America/Belize|North America|Central America
CA|Canada|CAN|1|CAD|en|America/Toronto|North America|Northern America
CD|DR Congo|COD|243|CDF|en|Africa/Kinshasa|Africa|Middle Africa
CF|Central African Republic|CAF|236|XAF|en|Africa/Bangui|Africa|Middle Africa
CG|Congo|COG|242|XAF|en|Africa/Brazzaville|Africa|Middle Africa
CH|Switzerland|CHE|41|CHF|en|Europe/Zurich|Europe|Western Europe
CI|Côte d’Ivoire|CIV|225|XOF|en|Africa/Abidjan|Africa|Western Africa
CK|Cook Islands|COK|682|NZD|en|Pacific/Rarotonga|Oceania|Polynesia
CL|Chile|CHL|56|CLP|en|America/Santiago|Latin America|South America
CM|Cameroon|CMR|237|XAF|en|Africa/Douala|Africa|Middle Africa
CN|China|CHN|86|CNY|en|Asia/Shanghai|Asia|Eastern Asia
CO|Colombia|COL|57|COP|en|America/Bogota|Latin America|South America
CR|Costa Rica|CRI|506|CRC|en|America/Costa_Rica|North America|Central America
CU|Cuba|CUB|53|CUP|en|America/Havana|North America|Caribbean
CV|Cabo Verde|CPV|238|CVE|en|Atlantic/Cape_Verde|Africa|Western Africa
CW|Curaçao|CUW|599|ANG|en|America/Curacao|North America|Caribbean
CY|Cyprus|CYP|357|EUR|en|Asia/Nicosia|Asia|Western Asia
CZ|Czechia|CZE|420|CZK|en|Europe/Prague|Europe|Eastern Europe
DE|Germany|DEU|49|EUR|en|Europe/Berlin|Europe|Western Europe
DJ|Djibouti|DJI|253|DJF|en|Africa/Djibouti|Africa|Eastern Africa
DK|Denmark|DNK|45|DKK|en|Europe/Copenhagen|Europe|Northern Europe
DM|Dominica|DMA|1|XCD|en|America/Dominica|North America|Caribbean
DO|Dominican Republic|DOM|1|DOP|en|America/Santo_Domingo|North America|Caribbean
DZ|Algeria|DZA|213|DZD|ar|Africa/Algiers|MENA|Northern Africa
EC|Ecuador|ECU|593|USD|en|America/Guayaquil|Latin America|South America
EE|Estonia|EST|372|EUR|en|Europe/Tallinn|Europe|Northern Europe
EG|Egypt|EGY|20|EGP|ar|Africa/Cairo|MENA|Northern Africa
EH|Western Sahara|ESH|212|MAD|en|Africa/El_Aaiun|MENA|Northern Africa
ER|Eritrea|ERI|291|ERN|en|Africa/Asmara|Africa|Eastern Africa
ES|Spain|ESP|34|EUR|en|Europe/Madrid|Europe|Southern Europe
ET|Ethiopia|ETH|251|ETB|en|Africa/Addis_Ababa|Africa|Eastern Africa
FI|Finland|FIN|358|EUR|en|Europe/Helsinki|Europe|Northern Europe
FJ|Fiji|FJI|679|FJD|en|Pacific/Fiji|Oceania|Melanesia
FK|Falkland Islands|FLK|500|FKP|en|Atlantic/Stanley|Latin America|South America
FM|Micronesia|FSM|691|USD|en|Pacific/Chuuk|Oceania|Micronesia
FO|Faroe Islands|FRO|298|DKK|en|Atlantic/Faroe|Europe|Northern Europe
FR|France|FRA|33|EUR|en|Europe/Paris|Europe|Western Europe
GA|Gabon|GAB|241|XAF|en|Africa/Libreville|Africa|Middle Africa
GB|United Kingdom|GBR|44|GBP|en|Europe/London|Europe|Northern Europe
GD|Grenada|GRD|1|XCD|en|America/Grenada|North America|Caribbean
GE|Georgia|GEO|995|GEL|en|Asia/Tbilisi|Asia|Western Asia
GF|French Guiana|GUF|594|EUR|en|America/Cayenne|Latin America|South America
GG|Guernsey|GGY|44|GBP|en|Europe/Guernsey|Europe|Northern Europe
GH|Ghana|GHA|233|GHS|en|Africa/Accra|Africa|Western Africa
GI|Gibraltar|GIB|350|GIP|en|Europe/Gibraltar|Europe|Southern Europe
GL|Greenland|GRL|299|DKK|en|America/Nuuk|North America|Northern America
GM|Gambia|GMB|220|GMD|en|Africa/Banjul|Africa|Western Africa
GN|Guinea|GIN|224|GNF|en|Africa/Conakry|Africa|Western Africa
GP|Guadeloupe|GLP|590|EUR|en|America/Guadeloupe|North America|Caribbean
GQ|Equatorial Guinea|GNQ|240|XAF|en|Africa/Malabo|Africa|Middle Africa
GR|Greece|GRC|30|EUR|en|Europe/Athens|Europe|Southern Europe
GT|Guatemala|GTM|502|GTQ|en|America/Guatemala|North America|Central America
GU|Guam|GUM|1|USD|en|Pacific/Guam|Oceania|Micronesia
GW|Guinea-Bissau|GNB|245|XOF|en|Africa/Bissau|Africa|Western Africa
GY|Guyana|GUY|592|GYD|en|America/Guyana|Latin America|South America
HK|Hong Kong|HKG|852|HKD|en|Asia/Hong_Kong|Asia|Eastern Asia
HN|Honduras|HND|504|HNL|en|America/Tegucigalpa|North America|Central America
HR|Croatia|HRV|385|EUR|en|Europe/Zagreb|Europe|Southern Europe
HT|Haiti|HTI|509|HTG|en|America/Port-au-Prince|North America|Caribbean
HU|Hungary|HUN|36|HUF|en|Europe/Budapest|Europe|Eastern Europe
ID|Indonesia|IDN|62|IDR|en|Asia/Jakarta|Asia|South-Eastern Asia
IE|Ireland|IRL|353|EUR|en|Europe/Dublin|Europe|Northern Europe
IL|Israel|ISR|972|ILS|en|Asia/Jerusalem|Asia|Western Asia
IM|Isle of Man|IMN|44|GBP|en|Europe/Isle_of_Man|Europe|Northern Europe
IN|India|IND|91|INR|en|Asia/Kolkata|Asia|Southern Asia
IO|British Indian Ocean Territory|IOT|246|USD|en|Indian/Chagos|Asia|Southern Asia
IQ|Iraq|IRQ|964|IQD|ar|Asia/Baghdad|MENA|Western Asia
IR|Iran|IRN|98|IRR|fa|Asia/Tehran|Asia|Southern Asia
IS|Iceland|ISL|354|ISK|en|Atlantic/Reykjavik|Europe|Northern Europe
IT|Italy|ITA|39|EUR|en|Europe/Rome|Europe|Southern Europe
JE|Jersey|JEY|44|GBP|en|Europe/Jersey|Europe|Northern Europe
JM|Jamaica|JAM|1|JMD|en|America/Jamaica|North America|Caribbean
JO|Jordan|JOR|962|JOD|ar|Asia/Amman|MENA|Western Asia
JP|Japan|JPN|81|JPY|en|Asia/Tokyo|Asia|Eastern Asia
KE|Kenya|KEN|254|KES|en|Africa/Nairobi|Africa|Eastern Africa
KG|Kyrgyzstan|KGZ|996|KGS|en|Asia/Bishkek|Asia|Central Asia
KH|Cambodia|KHM|855|KHR|en|Asia/Phnom_Penh|Asia|South-Eastern Asia
KI|Kiribati|KIR|686|AUD|en|Pacific/Tarawa|Oceania|Micronesia
KM|Comoros|COM|269|KMF|en|Indian/Comoro|Africa|Eastern Africa
KN|Saint Kitts and Nevis|KNA|1|XCD|en|America/St_Kitts|North America|Caribbean
KP|North Korea|PRK|850|KPK|en|Asia/Pyongyang|Asia|Eastern Asia
KR|South Korea|KOR|82|KRW|en|Asia/Seoul|Asia|Eastern Asia
KW|Kuwait|KWT|965|KWD|ar|Asia/Kuwait|MENA|Western Asia
KY|Cayman Islands|CYM|1|KYD|en|America/Cayman|North America|Caribbean
KZ|Kazakhstan|KAZ|7|KZT|en|Asia/Almaty|Asia|Central Asia
LA|Laos|LAO|856|LAK|en|Asia/Vientiane|Asia|South-Eastern Asia
LB|Lebanon|LBN|961|LBP|ar|Asia/Beirut|MENA|Western Asia
LC|Saint Lucia|LCA|1|XCD|en|America/St_Lucia|North America|Caribbean
LI|Liechtenstein|LIE|423|CHF|en|Europe/Vaduz|Europe|Western Europe
LK|Sri Lanka|LKA|94|LKR|en|Asia/Colombo|Asia|Southern Asia
LR|Liberia|LBR|231|LRD|en|Africa/Monrovia|Africa|Western Africa
LS|Lesotho|LSO|266|LSL|en|Africa/Maseru|Africa|Southern Africa
LT|Lithuania|LTU|370|EUR|en|Europe/Vilnius|Europe|Northern Europe
LU|Luxembourg|LUX|352|EUR|en|Europe/Luxembourg|Europe|Western Europe
LV|Latvia|LVA|371|EUR|en|Europe/Riga|Europe|Northern Europe
LY|Libya|LBY|218|LYD|ar|Africa/Tripoli|MENA|Northern Africa
MA|Morocco|MAR|212|MAD|ar|Africa/Casablanca|MENA|Northern Africa
MC|Monaco|MCO|377|EUR|en|Europe/Monaco|Europe|Western Europe
MD|Moldova|MDA|373|MDL|en|Europe/Chisinau|Europe|Eastern Europe
ME|Montenegro|MNE|382|EUR|en|Europe/Podgorica|Europe|Southern Europe
MF|Saint Martin|MAF|590|EUR|en|America/Marigot|North America|Caribbean
MG|Madagascar|MDG|261|MGA|en|Indian/Antananarivo|Africa|Eastern Africa
MH|Marshall Islands|MHL|692|USD|en|Pacific/Majuro|Oceania|Micronesia
MK|North Macedonia|MKD|389|MKD|en|Europe/Skopje|Europe|Southern Europe
ML|Mali|MLI|223|XOF|en|Africa/Bamako|Africa|Western Africa
MM|Myanmar|MMR|95|MMK|en|Asia/Yangon|Asia|South-Eastern Asia
MN|Mongolia|MNG|976|MNT|en|Asia/Ulaanbaatar|Asia|Eastern Asia
MO|Macao|MAC|853|MOP|en|Asia/Macau|Asia|Eastern Asia
MP|Northern Mariana Islands|MNP|1|USD|en|Pacific/Saipan|Oceania|Micronesia
MQ|Martinique|MTQ|596|EUR|en|America/Martinique|North America|Caribbean
MR|Mauritania|MRT|222|MRU|en|Africa/Nouakchott|Africa|Western Africa
MS|Montserrat|MSR|1|XCD|en|America/Montserrat|North America|Caribbean
MT|Malta|MLT|356|EUR|en|Europe/Malta|Europe|Southern Europe
MU|Mauritius|MUS|230|MUR|en|Indian/Mauritius|Africa|Eastern Africa
MV|Maldives|MDV|960|MVR|en|Indian/Maldives|Asia|Southern Asia
MW|Malawi|MWI|265|MWK|en|Africa/Blantyre|Africa|Eastern Africa
MX|Mexico|MEX|52|MXN|en|America/Mexico_City|Latin America|Central America
MY|Malaysia|MYS|60|MYR|en|Asia/Kuala_Lumpur|Asia|South-Eastern Asia
MZ|Mozambique|MOZ|258|MZN|en|Africa/Maputo|Africa|Eastern Africa
NA|Namibia|NAM|264|NAD|en|Africa/Windhoek|Africa|Southern Africa
NC|New Caledonia|NCL|687|XPF|en|Pacific/Noumea|Oceania|Melanesia
NE|Niger|NER|227|XOF|en|Africa/Niamey|Africa|Western Africa
NF|Norfolk Island|NFK|672|AUD|en|Pacific/Norfolk|Oceania|Australia and New Zealand
NG|Nigeria|NGA|234|NGN|en|Africa/Lagos|Africa|Western Africa
NI|Nicaragua|NIC|505|NIO|en|America/Managua|North America|Central America
NL|Netherlands|NLD|31|EUR|en|Europe/Amsterdam|Europe|Western Europe
NO|Norway|NOR|47|NOK|en|Europe/Oslo|Europe|Northern Europe
NP|Nepal|NPL|977|NPR|en|Asia/Kathmandu|Asia|Southern Asia
NR|Nauru|NRU|674|AUD|en|Pacific/Nauru|Oceania|Micronesia
NU|Niue|NIU|683|NZD|en|Pacific/Niue|Oceania|Polynesia
NZ|New Zealand|NZL|64|NZD|en|Pacific/Auckland|Oceania|Australia and New Zealand
OM|Oman|OMN|968|OMR|ar|Asia/Muscat|MENA|Western Asia
PA|Panama|PAN|507|PAB|en|America/Panama|North America|Central America
PE|Peru|PER|51|PEN|en|America/Lima|Latin America|South America
PF|French Polynesia|PYF|689|XPF|en|Pacific/Tahiti|Oceania|Polynesia
PG|Papua New Guinea|PNG|675|PGK|en|Pacific/Port_Moresby|Oceania|Melanesia
PH|Philippines|PHL|63|PHP|en|Asia/Manila|Asia|South-Eastern Asia
PK|Pakistan|PAK|92|PKR|en|Asia/Karachi|Asia|Southern Asia
PL|Poland|POL|48|PLN|en|Europe/Warsaw|Europe|Eastern Europe
PM|Saint Pierre and Miquelon|SPM|508|EUR|en|America/Miquelon|North America|Northern America
PR|Puerto Rico|PRI|1|USD|en|America/Puerto_Rico|North America|Caribbean
PS|Palestine|PSE|970|ILS|ar|Asia/Gaza|Asia|Western Asia
PT|Portugal|PRT|351|EUR|en|Europe/Lisbon|Europe|Southern Europe
PW|Palau|PLW|680|USD|en|Pacific/Palau|Oceania|Micronesia
PY|Paraguay|PRY|595|PYG|en|America/Asuncion|Latin America|South America
QA|Qatar|QAT|974|QAR|ar|Asia/Qatar|MENA|Western Asia
RE|Réunion|REU|262|EUR|en|Indian/Reunion|Africa|Eastern Africa
RO|Romania|ROU|40|RON|en|Europe/Bucharest|Europe|Eastern Europe
RS|Serbia|SRB|381|RSD|en|Europe/Belgrade|Europe|Southern Europe
RU|Russia|RUS|7|RUB|en|Europe/Moscow|Europe|Eastern Europe
RW|Rwanda|RWA|250|RWF|en|Africa/Kigali|Africa|Eastern Africa
SA|Saudi Arabia|SAU|966|SAR|ar|Asia/Riyadh|MENA|Western Asia
SB|Solomon Islands|SLB|677|SBD|en|Pacific/Guadalcanal|Oceania|Melanesia
SC|Seychelles|SYC|248|SCR|en|Indian/Mahe|Africa|Eastern Africa
SD|Sudan|SDN|249|SDG|ar|Africa/Khartoum|MENA|Northern Africa
SE|Sweden|SWE|46|SEK|en|Europe/Stockholm|Europe|Northern Europe
SG|Singapore|SGP|65|SGD|en|Asia/Singapore|Asia|South-Eastern Asia
SI|Slovenia|SVN|386|EUR|en|Europe/Ljubljana|Europe|Southern Europe
SK|Slovakia|SVK|421|EUR|en|Europe/Bratislava|Europe|Eastern Europe
SL|Sierra Leone|SLE|232|SLL|en|Africa/Freetown|Africa|Western Africa
SM|San Marino|SMR|378|EUR|en|Europe/San_Marino|Europe|Southern Europe
SN|Senegal|SEN|221|XOF|en|Africa/Dakar|Africa|Western Africa
SO|Somalia|SOM|252|SOS|en|Africa/Mogadishu|Africa|Eastern Africa
SR|Suriname|SUR|597|SRD|en|America/Paramaribo|Latin America|South America
SS|South Sudan|SSD|211|SSP|en|Africa/Juba|Africa|Eastern Africa
ST|São Tomé and Príncipe|STP|239|STN|en|Africa/Sao_Tome|Africa|Middle Africa
SV|El Salvador|SLV|503|USD|en|America/El_Salvador|North America|Central America
SX|Sint Maarten|SXM|1|ANG|en|America/Lower_Prons|North America|Caribbean
SY|Syria|SYR|963|SYP|ar|Asia/Damascus|MENA|Western Asia
SZ|Eswatini|SWZ|268|SZL|en|Africa/Mbabane|Africa|Southern Africa
TC|Turks and Caicos Islands|TCA|1|USD|en|America/Grand_Turk|North America|Caribbean
TD|Chad|TCD|235|XAF|en|Africa/Ndjamena|Africa|Middle Africa
TG|Togo|TGO|228|XOF|en|Africa/Lome|Africa|Western Africa
TH|Thailand|THA|66|THB|en|Asia/Bangkok|Asia|South-Eastern Asia
TJ|Tajikistan|TJK|992|TJS|en|Asia/Dushanbe|Asia|Central Asia
TK|Tokelau|TKL|690|NZD|en|Pacific/Fakaofo|Oceania|Polynesia
TL|Timor-Leste|TLS|670|USD|en|Asia/Dili|Asia|South-Eastern Asia
TM|Turkmenistan|TKM|993|TMT|en|Asia/Ashgabat|Asia|Central Asia
TN|Tunisia|TUN|216|TND|ar|Africa/Tunis|MENA|Northern Africa
TO|Tonga|TON|676|TOP|en|Pacific/Tongatapu|Oceania|Polynesia
TR|Türkiye|TUR|90|TRY|tr|Europe/Istanbul|Europe|Western Asia
TT|Trinidad and Tobago|TTO|1|TTD|en|America/Port_of_Spain|North America|Caribbean
TV|Tuvalu|TUV|688|AUD|en|Pacific/Funafuti|Oceania|Polynesia
TW|Taiwan|TWN|886|TWD|en|Asia/Taipei|Asia|Eastern Asia
TZ|Tanzania|TZA|255|TZS|en|Africa/Dar_es_Salaam|Africa|Eastern Africa
UA|Ukraine|UKR|380|UAH|en|Europe/Kiev|Europe|Eastern Europe
UG|Uganda|UGA|256|UGX|en|Africa/Kampala|Africa|Eastern Africa
US|United States|USA|1|USD|en|America/New_York|North America|Northern America
UY|Uruguay|URY|598|UYU|en|America/Montevideo|Latin America|South America
UZ|Uzbekistan|UZB|998|UZS|en|Asia/Tashkent|Asia|Central Asia
VA|Vatican City|VAT|379|EUR|en|Europe/Vatican|Europe|Southern Europe
VC|Saint Vincent and the Grenadines|VCT|1|XCD|en|America/St_Vincent|North America|Caribbean
VE|Venezuela|VEN|58|VES|en|America/Caracas|Latin America|South America
VG|British Virgin Islands|VGB|1|USD|en|America/Tortola|North America|Caribbean
VI|U.S. Virgin Islands|VIR|1|USD|en|America/St_Thomas|North America|Caribbean
VN|Vietnam|VNM|84|VND|en|Asia/Ho_Chi_Minh|Asia|South-Eastern Asia
VU|Vanuatu|VUT|678|VUV|en|Pacific/Port_Vila|Oceania|Melanesia
WF|Wallis and Futuna|WLF|681|XPF|en|Pacific/Wallis|Oceania|Polynesia
WS|Samoa|WSM|685|WST|en|Pacific/Apia|Oceania|Polynesia
XK|Kosovo|XKX|383|EUR|en|Europe/Belgrade|Europe|Southern Europe
YE|Yemen|YEM|967|YER|ar|Asia/Aden|MENA|Western Asia
YT|Mayotte|MYT|262|EUR|en|Indian/Mayotte|Africa|Eastern Africa
ZA|South Africa|ZAF|27|ZAR|en|Africa/Johannesburg|Africa|Southern Africa
ZM|Zambia|ZMB|260|ZMW|en|Africa/Lusaka|Africa|Eastern Africa
ZW|Zimbabwe|ZWE|263|ZWG|en|Africa/Harare|Africa|Southern Africa';

    public function run(): void
    {
        foreach (explode("\n", self::ROWS) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            [$iso2, $name, $iso3, $dial, $currency, $locale, $tz, $region, $subregion] = explode('|', $line);

            DB::table('countries')->updateOrInsert(
                ['iso2' => $iso2],
                [
                    'name' => $name,
                    'iso3' => $iso3,
                    'dial_code' => $dial,
                    'currency' => $currency,
                    'locale' => $locale,
                    'timezone' => $tz,
                    'region' => $region,
                    'sub_region' => $subregion,
                    'enabled' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
