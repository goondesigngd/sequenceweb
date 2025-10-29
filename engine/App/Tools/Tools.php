<?php

/* Ir migrando para trait e PSR-4 com uso de name spaces
 * os proximos metodos deve ser implementados aqui dentro */

//namespace App\Tools;

trait Tools
{

    /**
     * Seconds in microtime
     */
    private static $ellipsed_time;

    /**
     *
     */
    public function removeArquivosImgFisicos($path)
    {

    }

    /**
     * Save seconds in microtime
     * See controllers of API
     */
    public static function setStartTime()
    {
        return self::$ellipsed_time = microtime(true);
    }

    /**
     * Save seconds in microtime
     * See controllers of API
     */
    public static function getEndTime()
    {
        return (microtime(true) - self::$ellipsed_time);
    }

    public function getMonth(int $index)
    {
        return ($this->getMonths())[$index] ?? "";
    }

    /**
     * Converts a long string of bytes into a readable format e.g KB, MB, GB, TB, YB
     *
     * @param {Int} num The number of bytes.
     */
    public function readableBytes($bytes)
    {
        $i = 0;
        $calc = 0;

        $sizes = array('B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB');

        if (!empty($bytes)) {
            $i = floor(log($bytes) / log(1024));
            $calc = ($bytes / pow(1024, $i)) * 1;
        }

        return sprintf('%.02F', $calc) . ' ' . $sizes[$i];
    }

    public function getDirSize($dir)
    {
        $file_directory = $dir;
        $output = (int) exec('du -sk ' . $file_directory);
        return $filesize = trim(str_replace($file_directory, '', $output)) * 1024;
    }

    public function getMonths()
    {

        $arrMonth = array();
        $arrMonth[] = "Janeiro";
        $arrMonth[] = "Fevereiro";
        $arrMonth[] = "Março";
        $arrMonth[] = "Abril";
        $arrMonth[] = "Maio";
        $arrMonth[] = "Junho";
        $arrMonth[] = "Julho";
        $arrMonth[] = "Agosto";
        $arrMonth[] = "Setembro";
        $arrMonth[] = "Outubro";
        $arrMonth[] = "Novembro";
        $arrMonth[] = "Dezembro";

        return $arrMonth;
    }

    //metodo de contexto de classe
    public function validaMailPadrao($email)
    {
        //$emailPadrao = '/^([a-zA-Z0-9_.\-]+)+@([a-zA-Z0-9_.\-]+)+$/';
        $emailPadrao = '/^([-[:alnum:]_.-.+])+@([[:lower:][:digit:]_.-]{3,})(.[[:lower:]]{2,3})(.[[:lower:]]{2})?$/';

        if ($email != "" && !preg_match($emailPadrao, trim(strtolower($email)))) {
            return false;
        } else {
            return true;
        }
    }

    //metodo de contexto de classe
    public function getDateFromString($value, $tp)
    {
        $matches = array();
        $value = trim($value);
        if (trim($tp) == 'dt') {
            // data
            $value = substr($value, 0, 10);
        }
        if (trim($tp) == 'tm') {
            // time
            $value = substr($value, 11, 8);
        }
        return $value;
    }

    /**
     * Get arround correctly for system
     */
    public function monetaryRound(float $value, $precision = 2)
    {
        return round($value, $precision);
    }

    /**
     * Get arround correctly for system
     */
    public function floatToInt($value, $precision = 2)
    {

        $value = (float) $value;

        $val = number_format($this->monetaryRound($value, $precision), $precision, '.', '');

        return str_replace('.', '', $val);
    }

    /**
     * For KG Controllers
     */
    public function decimalController(float $value)
    {
        return $this->monetaryRound($value, 4);
    }

    public function validateMonetaryNumber($value)
    {
        return preg_match('/^\d{1,6}(\.\d{1,2})?$/', $value);
    }

    /**
     * Exige que a API receba 0.00 ou 0
     */
    public function validateNumberException($object, $field)
    {

        if (isset($object->$field) && !empty($object->$field)) {

            if (!$this->validateMonetaryNumber($object->$field)) {
                throw new SequenceException("O Campo {$field} não cumpre a formatação numérica necessária que seria 0.00  está sendo passado {$object->$field} ");
            }

        }

    }

    public function setBase64Encode($value)
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    public function removeCharEnd($value, $char_count = 1)
    {
        $value = trim($value);
        return substr($value, 0, (strlen($value) - $char_count));
    }

    /**
     * Return uppercase
     */
    public function skuFormatter($value)
    {
        return strtoupper($this->remove_accents($this->createSlug($value)));
    }

    /**
     * Converts all accent characters to ASCII characters.
     *
     * If there are no accent characters, then the string given is just returned.
     *
     * @since 1.2.1
     *
     * @param string $string Text that might have accent characters
     * @return string Filtered string with replaced "nice" characters.
     */
    public function remove_accents($string)
    {
        if (!preg_match('/[\x80-\xff]/', $string)) {
            return $string;
        }

        if ($this->seems_utf8($string)) {
            $chars = array(
                // Decompositions for Latin-1 Supplement
                chr(195) . chr(128) => 'A', chr(195) . chr(129) => 'A', chr(195) . chr(130) => 'A', chr(195) . chr(131) => 'A', chr(195) . chr(132) => 'A', chr(195) . chr(133) => 'A', chr(195) . chr(135) => 'C', chr(195) . chr(136) => 'E', chr(195) . chr(137) => 'E', chr(195) . chr(138) => 'E', chr(195) . chr(139) => 'E', chr(195) . chr(140) => 'I', chr(195) . chr(141) => 'I', chr(195) . chr(142) => 'I', chr(195) . chr(143) => 'I', chr(195) . chr(145) => 'N', chr(195) . chr(146) => 'O', chr(195) . chr(147) => 'O', chr(195) . chr(148) => 'O', chr(195) . chr(149) => 'O', chr(195) . chr(150) => 'O', chr(195) . chr(153) => 'U', chr(195) . chr(154) => 'U', chr(195) . chr(155) => 'U', chr(195) . chr(156) => 'U', chr(195) . chr(157) => 'Y', chr(195) . chr(159) => 's', chr(195) . chr(160) => 'a', chr(195) . chr(161) => 'a', chr(195) . chr(162) => 'a', chr(195) . chr(163) => 'a', chr(195) . chr(164) => 'a', chr(195) . chr(165) => 'a', chr(195) . chr(167) => 'c', chr(195) . chr(168) => 'e', chr(195) . chr(169) => 'e', chr(195) . chr(170) => 'e', chr(195) . chr(171) => 'e', chr(195) . chr(172) => 'i', chr(195) . chr(173) => 'i', chr(195) . chr(174) => 'i', chr(195) . chr(175) => 'i', chr(195) . chr(177) => 'n', chr(195) . chr(178) => 'o', chr(195) . chr(179) => 'o', chr(195) . chr(180) => 'o', chr(195) . chr(181) => 'o', chr(195) . chr(182) => 'o', chr(195) . chr(182) => 'o', chr(195) . chr(185) => 'u', chr(195) . chr(186) => 'u', chr(195) . chr(187) => 'u', chr(195) . chr(188) => 'u', chr(195) . chr(189) => 'y', chr(195) . chr(191) => 'y',
                // Decompositions for Latin Extended-A
                chr(196) . chr(128) => 'A', chr(196) . chr(129) => 'a', chr(196) . chr(130) => 'A', chr(196) . chr(131) => 'a', chr(196) . chr(132) => 'A', chr(196) . chr(133) => 'a', chr(196) . chr(134) => 'C', chr(196) . chr(135) => 'c', chr(196) . chr(136) => 'C', chr(196) . chr(137) => 'c', chr(196) . chr(138) => 'C', chr(196) . chr(139) => 'c', chr(196) . chr(140) => 'C', chr(196) . chr(141) => 'c', chr(196) . chr(142) => 'D', chr(196) . chr(143) => 'd', chr(196) . chr(144) => 'D', chr(196) . chr(145) => 'd', chr(196) . chr(146) => 'E', chr(196) . chr(147) => 'e', chr(196) . chr(148) => 'E', chr(196) . chr(149) => 'e', chr(196) . chr(150) => 'E', chr(196) . chr(151) => 'e', chr(196) . chr(152) => 'E', chr(196) . chr(153) => 'e', chr(196) . chr(154) => 'E', chr(196) . chr(155) => 'e', chr(196) . chr(156) => 'G', chr(196) . chr(157) => 'g', chr(196) . chr(158) => 'G', chr(196) . chr(159) => 'g', chr(196) . chr(160) => 'G', chr(196) . chr(161) => 'g', chr(196) . chr(162) => 'G', chr(196) . chr(163) => 'g', chr(196) . chr(164) => 'H', chr(196) . chr(165) => 'h', chr(196) . chr(166) => 'H', chr(196) . chr(167) => 'h', chr(196) . chr(168) => 'I', chr(196) . chr(169) => 'i', chr(196) . chr(170) => 'I', chr(196) . chr(171) => 'i', chr(196) . chr(172) => 'I', chr(196) . chr(173) => 'i', chr(196) . chr(174) => 'I', chr(196) . chr(175) => 'i', chr(196) . chr(176) => 'I', chr(196) . chr(177) => 'i', chr(196) . chr(178) => 'IJ', chr(196) . chr(179) => 'ij', chr(196) . chr(180) => 'J', chr(196) . chr(181) => 'j', chr(196) . chr(182) => 'K', chr(196) . chr(183) => 'k', chr(196) . chr(184) => 'k', chr(196) . chr(185) => 'L', chr(196) . chr(186) => 'l', chr(196) . chr(187) => 'L', chr(196) . chr(188) => 'l', chr(196) . chr(189) => 'L', chr(196) . chr(190) => 'l', chr(196) . chr(191) => 'L', chr(197) . chr(128) => 'l', chr(197) . chr(129) => 'L', chr(197) . chr(130) => 'l', chr(197) . chr(131) => 'N', chr(197) . chr(132) => 'n', chr(197) . chr(133) => 'N', chr(197) . chr(134) => 'n', chr(197) . chr(135) => 'N', chr(197) . chr(136) => 'n', chr(197) . chr(137) => 'N', chr(197) . chr(138) => 'n', chr(197) . chr(139) => 'N', chr(197) . chr(140) => 'O', chr(197) . chr(141) => 'o', chr(197) . chr(142) => 'O', chr(197) . chr(143) => 'o', chr(197) . chr(144) => 'O', chr(197) . chr(145) => 'o', chr(197) . chr(146) => 'OE', chr(197) . chr(147) => 'oe', chr(197) . chr(148) => 'R', chr(197) . chr(149) => 'r', chr(197) . chr(150) => 'R', chr(197) . chr(151) => 'r', chr(197) . chr(152) => 'R', chr(197) . chr(153) => 'r', chr(197) . chr(154) => 'S', chr(197) . chr(155) => 's', chr(197) . chr(156) => 'S', chr(197) . chr(157) => 's', chr(197) . chr(158) => 'S', chr(197) . chr(159) => 's', chr(197) . chr(160) => 'S', chr(197) . chr(161) => 's', chr(197) . chr(162) => 'T', chr(197) . chr(163) => 't', chr(197) . chr(164) => 'T', chr(197) . chr(165) => 't', chr(197) . chr(166) => 'T', chr(197) . chr(167) => 't', chr(197) . chr(168) => 'U', chr(197) . chr(169) => 'u', chr(197) . chr(170) => 'U', chr(197) . chr(171) => 'u', chr(197) . chr(172) => 'U', chr(197) . chr(173) => 'u', chr(197) . chr(174) => 'U', chr(197) . chr(175) => 'u', chr(197) . chr(176) => 'U', chr(197) . chr(177) => 'u', chr(197) . chr(178) => 'U', chr(197) . chr(179) => 'u', chr(197) . chr(180) => 'W', chr(197) . chr(181) => 'w', chr(197) . chr(182) => 'Y', chr(197) . chr(183) => 'y', chr(197) . chr(184) => 'Y', chr(197) . chr(185) => 'Z', chr(197) . chr(186) => 'z', chr(197) . chr(187) => 'Z', chr(197) . chr(188) => 'z', chr(197) . chr(189) => 'Z', chr(197) . chr(190) => 'z', chr(197) . chr(191) => 's',
                // Euro Sign
                chr(226) . chr(130) . chr(172) => 'E',
                // GBP (Pound) Sign
                chr(194) . chr(163) => '');
            $string = strtr($string, $chars);
        } else {
            // Assume ISO-8859-1 if not UTF-8
            $chars['in'] = chr(128) . chr(131) . chr(138) . chr(142) . chr(154) . chr(158) . chr(159) . chr(162) . chr(165) . chr(181) . chr(192) . chr(193) . chr(194) . chr(195) . chr(196) . chr(197) . chr(199) . chr(200) . chr(201) . chr(202) . chr(203) . chr(204) . chr(205) . chr(206) . chr(207) . chr(209) . chr(210) . chr(211) . chr(212) . chr(213) . chr(214) . chr(216) . chr(217) . chr(218) . chr(219) . chr(220) . chr(221) . chr(224) . chr(225) . chr(226) . chr(227) . chr(228) . chr(229) . chr(231) . chr(232) . chr(233) . chr(234) . chr(235) . chr(236) . chr(237) . chr(238) . chr(239) . chr(241) . chr(242) . chr(243) . chr(244) . chr(245) . chr(246) . chr(248) . chr(249) . chr(250) . chr(251) . chr(252) . chr(253) . chr(255);
            $chars['out'] = "EfSZszYcYuAAAAAACEEEEIIIINOOOOOOUUUUYaaaaaaceeeeiiiinoooooouuuuyy";
            $string = strtr($string, $chars['in'], $chars['out']);
            $double_chars['in'] = array(chr(140), chr(156), chr(198), chr(208), chr(222), chr(223), chr(230), chr(240), chr(254));
            $double_chars['out'] = array('OE', 'oe', 'AE', 'DH', 'TH', 'ss', 'ae', 'dh', 'th');
            $string = str_replace($double_chars['in'], $double_chars['out'], $string);
        }
        return $string;
    }

    /**
     * Checks to see if a string is utf8 encoded.
     *
     * NOTE: This function checks for 5-Byte sequences, UTF8
     *       has Bytes Sequences with a maximum length of 4.
     *
     * @author bmorel at ssi dot fr (modified)
     * @since 1.2.1
     *
     * @param string $str The string to be checked
     * @return bool True if $str fits a UTF-8 model, false otherwise.
     */
    public function seems_utf8($str)
    {
        $length = strlen($str);
        for ($i = 0; $i < $length; $i++) {
            $c = ord($str[$i]);
            if ($c < 0x80) {
                $n = 0;
            }

            # 0bbbbbbb
            elseif (($c & 0xE0) == 0xC0) {
                $n = 1;
            }

            # 110bbbbb
            elseif (($c & 0xF0) == 0xE0) {
                $n = 2;
            }

            # 1110bbbb
            elseif (($c & 0xF8) == 0xF0) {
                $n = 3;
            }

            # 11110bbb
            elseif (($c & 0xFC) == 0xF8) {
                $n = 4;
            }

            # 111110bb
            elseif (($c & 0xFE) == 0xFC) {
                $n = 5;
            }

            # 1111110b
            else {
                return false;
            }

            # Does not match any model
            for ($j = 0; $j < $n; $j++) { # n bytes matching 10bbbbbb follow ?
            if ((++$i == $length) || ((ord($str[$i]) & 0xC0) != 0x80)) {
                return false;
            }

            }
        }
        return true;
    }

    /**
     * Encode the Unicode values to be used in the URI.
     *
     * @since 1.5.0
     *
     * @param string $utf8_string
     * @param int $length Max length of the string
     * @return string String with Unicode encoded for URI.
     */
    public function utf8_uri_encode($utf8_string, $length = 0)
    {
        $unicode = '';
        $values = array();
        $num_octets = 1;
        $unicode_length = 0;
        $string_length = strlen($utf8_string);
        for ($i = 0; $i < $string_length; $i++) {
            $value = ord($utf8_string[$i]);
            if ($value < 128) {
                if ($length && ($unicode_length >= $length)) {
                    break;
                }

                $unicode .= chr($value);
                $unicode_length++;
            } else {
                if (getCounter($values) == 0) {
                    $num_octets = ($value < 224) ? 2 : 3;
                }

                $values[] = $value;
                if ($length && ($unicode_length + ($num_octets * 3)) > $length) {
                    break;
                }

                if (getCounter($values) == $num_octets) {
                    if ($num_octets == 3) {
                        $unicode .= '%' . dechex($values[0]) . '%' . dechex($values[1]) . '%' . dechex($values[2]);
                        $unicode_length += 9;
                    } else {
                        $unicode .= '%' . dechex($values[0]) . '%' . dechex($values[1]);
                        $unicode_length += 6;
                    }
                    $values = array();
                    $num_octets = 1;
                }
            }
        }
        return $unicode;
    }

    /**
     * Sanitizes title, replacing whitespace with dashes.
     *
     * Limits the output to alphanumeric characters, underscore (_) and dash (-).
     * Whitespace becomes a dash.
     *
     * @since 1.2.0
     *
     * @param string $title The title to be sanitized.
     * @return string The sanitized title.
     */
    // public function sanitize_title_with_dashes($title)
    // {
    //     $title = strip_tags($title);
    //     // Preserve escaped octets.
    //     $title = preg_replace('|%([a-fA-F0-9][a-fA-F0-9])|', '---$1---', $title);
    //     // Remove percent signs that are not part of an octet.
    //     $title = str_replace('%', '', $title);
    //     // Restore octets.
    //     $title = preg_replace('|---([a-fA-F0-9][a-fA-F0-9])---|', '%$1', $title);
    //     $title = $this->remove_accents($title);
    //     if ($this->seems_utf8($title)) {
    //         if (function_exists('mb_strtolower')) {
    //             $title = mb_strtolower($title, 'UTF-8');
    //         }
    //         $title = $this->utf8_uri_encode($title, 200);
    //     }
    //     $title = strtolower($title);
    //     $title = preg_replace('/&.+?;/', '', $title);
    //     // kill entities
    //     $title = str_replace('.', '-', $title);
    //     $title = preg_replace('/[^%a-z0-9 _-]/', '', $title);
    //     $title = preg_replace('/\s+/', '-', $title);
    //     $title = preg_replace('|-+|', '-', $title);
    //     $title = trim($title, '-');
    //     return $title;
    // }

    public function createSlug($str)
    {
        return static::strslug($str);
    }

    /**
     * Returns the replacements for the ascii method.
     *
     * Note: Adapted from Stringy\Stringy.
     *
     * @see https://github.com/danielstjules/Stringy/blob/2.3.1/LICENSE.txt
     *
     * @return array
     */
    protected static function charsArray()
    {
        static $charsArray;

        if (isset($charsArray)) {
            return $charsArray;
        }

        return $charsArray = [
            '0' => ['°', '₀', '۰'],
            '1' => ['¹', '₁', '۱'],
            '2' => ['²', '₂', '۲'],
            '3' => ['³', '₃', '۳'],
            '4' => ['⁴', '₄', '۴', '٤'],
            '5' => ['⁵', '₅', '۵', '٥'],
            '6' => ['⁶', '₆', '۶', '٦'],
            '7' => ['⁷', '₇', '۷'],
            '8' => ['⁸', '₈', '۸'],
            '9' => ['⁹', '₉', '۹'],
            'a' => ['à', 'á', 'ả', 'ã', 'ạ', 'ă', 'ắ', 'ằ', 'ẳ', 'ẵ', 'ặ', 'â', 'ấ', 'ầ', 'ẩ', 'ẫ', 'ậ', 'ā', 'ą', 'å', 'α', 'ά', 'ἀ', 'ἁ', 'ἂ', 'ἃ', 'ἄ', 'ἅ', 'ἆ', 'ἇ', 'ᾀ', 'ᾁ', 'ᾂ', 'ᾃ', 'ᾄ', 'ᾅ', 'ᾆ', 'ᾇ', 'ὰ', 'ά', 'ᾰ', 'ᾱ', 'ᾲ', 'ᾳ', 'ᾴ', 'ᾶ', 'ᾷ', 'а', 'أ', 'အ', 'ာ', 'ါ', 'ǻ', 'ǎ', 'ª', 'ა', 'अ', 'ا'],
            'b' => ['б', 'β', 'Ъ', 'Ь', 'ب', 'ဗ', 'ბ'],
            'c' => ['ç', 'ć', 'č', 'ĉ', 'ċ'],
            'd' => ['ď', 'ð', 'đ', 'ƌ', 'ȡ', 'ɖ', 'ɗ', 'ᵭ', 'ᶁ', 'ᶑ', 'д', 'δ', 'د', 'ض', 'ဍ', 'ဒ', 'დ'],
            'e' => ['é', 'è', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ế', 'ề', 'ể', 'ễ', 'ệ', 'ë', 'ē', 'ę', 'ě', 'ĕ', 'ė', 'ε', 'έ', 'ἐ', 'ἑ', 'ἒ', 'ἓ', 'ἔ', 'ἕ', 'ὲ', 'έ', 'е', 'ё', 'э', 'є', 'ə', 'ဧ', 'ေ', 'ဲ', 'ე', 'ए', 'إ', 'ئ'],
            'f' => ['ф', 'φ', 'ف', 'ƒ', 'ფ'],
            'g' => ['ĝ', 'ğ', 'ġ', 'ģ', 'г', 'ґ', 'γ', 'ဂ', 'გ', 'گ'],
            'h' => ['ĥ', 'ħ', 'η', 'ή', 'ح', 'ه', 'ဟ', 'ှ', 'ჰ'],
            'i' => ['í', 'ì', 'ỉ', 'ĩ', 'ị', 'î', 'ï', 'ī', 'ĭ', 'į', 'ı', 'ι', 'ί', 'ϊ', 'ΐ', 'ἰ', 'ἱ', 'ἲ', 'ἳ', 'ἴ', 'ἵ', 'ἶ', 'ἷ', 'ὶ', 'ί', 'ῐ', 'ῑ', 'ῒ', 'ΐ', 'ῖ', 'ῗ', 'і', 'ї', 'и', 'ဣ', 'ိ', 'ီ', 'ည်', 'ǐ', 'ი', 'इ'],
            'j' => ['ĵ', 'ј', 'Ј', 'ჯ', 'ج'],
            'k' => ['ķ', 'ĸ', 'к', 'κ', 'Ķ', 'ق', 'ك', 'က', 'კ', 'ქ', 'ک'],
            'l' => ['ł', 'ľ', 'ĺ', 'ļ', 'ŀ', 'л', 'λ', 'ل', 'လ', 'ლ'],
            'm' => ['м', 'μ', 'م', 'မ', 'მ'],
            'n' => ['ñ', 'ń', 'ň', 'ņ', 'ŉ', 'ŋ', 'ν', 'н', 'ن', 'န', 'ნ'],
            'o' => ['ó', 'ò', 'ỏ', 'õ', 'ọ', 'ô', 'ố', 'ồ', 'ổ', 'ỗ', 'ộ', 'ơ', 'ớ', 'ờ', 'ở', 'ỡ', 'ợ', 'ø', 'ō', 'ő', 'ŏ', 'ο', 'ὀ', 'ὁ', 'ὂ', 'ὃ', 'ὄ', 'ὅ', 'ὸ', 'ό', 'о', 'و', 'θ', 'ို', 'ǒ', 'ǿ', 'º', 'ო', 'ओ'],
            'p' => ['п', 'π', 'ပ', 'პ', 'پ'],
            'q' => ['ყ'],
            'r' => ['ŕ', 'ř', 'ŗ', 'р', 'ρ', 'ر', 'რ'],
            's' => ['ś', 'š', 'ş', 'с', 'σ', 'ș', 'ς', 'س', 'ص', 'စ', 'ſ', 'ს'],
            't' => ['ť', 'ţ', 'т', 'τ', 'ț', 'ت', 'ط', 'ဋ', 'တ', 'ŧ', 'თ', 'ტ'],
            'u' => ['ú', 'ù', 'ủ', 'ũ', 'ụ', 'ư', 'ứ', 'ừ', 'ử', 'ữ', 'ự', 'û', 'ū', 'ů', 'ű', 'ŭ', 'ų', 'µ', 'у', 'ဉ', 'ု', 'ူ', 'ǔ', 'ǖ', 'ǘ', 'ǚ', 'ǜ', 'უ', 'उ'],
            'v' => ['в', 'ვ', 'ϐ'],
            'w' => ['ŵ', 'ω', 'ώ', 'ဝ', 'ွ'],
            'x' => ['χ', 'ξ'],
            'y' => ['ý', 'ỳ', 'ỷ', 'ỹ', 'ỵ', 'ÿ', 'ŷ', 'й', 'ы', 'υ', 'ϋ', 'ύ', 'ΰ', 'ي', 'ယ'],
            'z' => ['ź', 'ž', 'ż', 'з', 'ζ', 'ز', 'ဇ', 'ზ'],
            'aa' => ['ع', 'आ', 'آ'],
            'ae' => ['ä', 'æ', 'ǽ'],
            'ai' => ['ऐ'],
            'at' => ['@'],
            'ch' => ['ч', 'ჩ', 'ჭ', 'چ'],
            'dj' => ['ђ', 'đ'],
            'dz' => ['џ', 'ძ'],
            'ei' => ['ऍ'],
            'gh' => ['غ', 'ღ'],
            'ii' => ['ई'],
            'ij' => ['ĳ'],
            'kh' => ['х', 'خ', 'ხ'],
            'lj' => ['љ'],
            'nj' => ['њ'],
            'oe' => ['ö', 'œ', 'ؤ'],
            'oi' => ['ऑ'],
            'oii' => ['ऒ'],
            'ps' => ['ψ'],
            'sh' => ['ш', 'შ', 'ش'],
            'shch' => ['щ'],
            'ss' => ['ß'],
            'sx' => ['ŝ'],
            'th' => ['þ', 'ϑ', 'ث', 'ذ', 'ظ'],
            'ts' => ['ц', 'ც', 'წ'],
            'ue' => ['ü'],
            'uu' => ['ऊ'],
            'ya' => ['я'],
            'yu' => ['ю'],
            'zh' => ['ж', 'ჟ', 'ژ'],
            '(c)' => ['©'],
            'A' => ['Á', 'À', 'Ả', 'Ã', 'Ạ', 'Ă', 'Ắ', 'Ằ', 'Ẳ', 'Ẵ', 'Ặ', 'Â', 'Ấ', 'Ầ', 'Ẩ', 'Ẫ', 'Ậ', 'Å', 'Ā', 'Ą', 'Α', 'Ά', 'Ἀ', 'Ἁ', 'Ἂ', 'Ἃ', 'Ἄ', 'Ἅ', 'Ἆ', 'Ἇ', 'ᾈ', 'ᾉ', 'ᾊ', 'ᾋ', 'ᾌ', 'ᾍ', 'ᾎ', 'ᾏ', 'Ᾰ', 'Ᾱ', 'Ὰ', 'Ά', 'ᾼ', 'А', 'Ǻ', 'Ǎ'],
            'B' => ['Б', 'Β', 'ब'],
            'C' => ['Ç', 'Ć', 'Č', 'Ĉ', 'Ċ'],
            'D' => ['Ď', 'Ð', 'Đ', 'Ɖ', 'Ɗ', 'Ƌ', 'ᴅ', 'ᴆ', 'Д', 'Δ'],
            'E' => ['É', 'È', 'Ẻ', 'Ẽ', 'Ẹ', 'Ê', 'Ế', 'Ề', 'Ể', 'Ễ', 'Ệ', 'Ë', 'Ē', 'Ę', 'Ě', 'Ĕ', 'Ė', 'Ε', 'Έ', 'Ἐ', 'Ἑ', 'Ἒ', 'Ἓ', 'Ἔ', 'Ἕ', 'Έ', 'Ὲ', 'Е', 'Ё', 'Э', 'Є', 'Ə'],
            'F' => ['Ф', 'Φ'],
            'G' => ['Ğ', 'Ġ', 'Ģ', 'Г', 'Ґ', 'Γ'],
            'H' => ['Η', 'Ή', 'Ħ'],
            'I' => ['Í', 'Ì', 'Ỉ', 'Ĩ', 'Ị', 'Î', 'Ï', 'Ī', 'Ĭ', 'Į', 'İ', 'Ι', 'Ί', 'Ϊ', 'Ἰ', 'Ἱ', 'Ἳ', 'Ἴ', 'Ἵ', 'Ἶ', 'Ἷ', 'Ῐ', 'Ῑ', 'Ὶ', 'Ί', 'И', 'І', 'Ї', 'Ǐ', 'ϒ'],
            'K' => ['К', 'Κ'],
            'L' => ['Ĺ', 'Ł', 'Л', 'Λ', 'Ļ', 'Ľ', 'Ŀ', 'ल'],
            'M' => ['М', 'Μ'],
            'N' => ['Ń', 'Ñ', 'Ň', 'Ņ', 'Ŋ', 'Н', 'Ν'],
            'O' => ['Ó', 'Ò', 'Ỏ', 'Õ', 'Ọ', 'Ô', 'Ố', 'Ồ', 'Ổ', 'Ỗ', 'Ộ', 'Ơ', 'Ớ', 'Ờ', 'Ở', 'Ỡ', 'Ợ', 'Ø', 'Ō', 'Ő', 'Ŏ', 'Ο', 'Ό', 'Ὀ', 'Ὁ', 'Ὂ', 'Ὃ', 'Ὄ', 'Ὅ', 'Ὸ', 'Ό', 'О', 'Θ', 'Ө', 'Ǒ', 'Ǿ'],
            'P' => ['П', 'Π'],
            'R' => ['Ř', 'Ŕ', 'Р', 'Ρ', 'Ŗ'],
            'S' => ['Ş', 'Ŝ', 'Ș', 'Š', 'Ś', 'С', 'Σ'],
            'T' => ['Ť', 'Ţ', 'Ŧ', 'Ț', 'Т', 'Τ'],
            'U' => ['Ú', 'Ù', 'Ủ', 'Ũ', 'Ụ', 'Ư', 'Ứ', 'Ừ', 'Ử', 'Ữ', 'Ự', 'Û', 'Ū', 'Ů', 'Ű', 'Ŭ', 'Ų', 'У', 'Ǔ', 'Ǖ', 'Ǘ', 'Ǚ', 'Ǜ'],
            'V' => ['В'],
            'W' => ['Ω', 'Ώ', 'Ŵ'],
            'X' => ['Χ', 'Ξ'],
            'Y' => ['Ý', 'Ỳ', 'Ỷ', 'Ỹ', 'Ỵ', 'Ÿ', 'Ῠ', 'Ῡ', 'Ὺ', 'Ύ', 'Ы', 'Й', 'Υ', 'Ϋ', 'Ŷ'],
            'Z' => ['Ź', 'Ž', 'Ż', 'З', 'Ζ'],
            'AE' => ['Ä', 'Æ', 'Ǽ'],
            'CH' => ['Ч'],
            'DJ' => ['Ђ'],
            'DZ' => ['Џ'],
            'GX' => ['Ĝ'],
            'HX' => ['Ĥ'],
            'IJ' => ['Ĳ'],
            'JX' => ['Ĵ'],
            'KH' => ['Х'],
            'LJ' => ['Љ'],
            'NJ' => ['Њ'],
            'OE' => ['Ö', 'Œ'],
            'PS' => ['Ψ'],
            'SH' => ['Ш'],
            'SHCH' => ['Щ'],
            'SS' => ['ẞ'],
            'TH' => ['Þ'],
            'TS' => ['Ц'],
            'UE' => ['Ü'],
            'YA' => ['Я'],
            'YU' => ['Ю'],
            'ZH' => ['Ж'],
            ' ' => ["\xC2\xA0", "\xE2\x80\x80", "\xE2\x80\x81", "\xE2\x80\x82", "\xE2\x80\x83", "\xE2\x80\x84", "\xE2\x80\x85", "\xE2\x80\x86", "\xE2\x80\x87", "\xE2\x80\x88", "\xE2\x80\x89", "\xE2\x80\x8A", "\xE2\x80\xAF", "\xE2\x81\x9F", "\xE3\x80\x80"],
        ];
    }

    /**
     * Transliterate a UTF-8 value to ASCII.
     *
     * @param  string  $value
     * @return string
     */
    public static function ascii($value)
    {
        foreach (static::charsArray() as $key => $val) {
            $value = str_replace($val, $key, $value);
        }

        return preg_replace('/[^\x20-\x7E]/u', '', $value);
    }

    /**
     * Generate a URL friendly "slug" from a given string.
     *
     * @param  string  $title
     * @param  string  $separator
     * @return string
     */
    public static function strslug($title, $separator = '-')
    {
        $title = static::ascii($title);

        // Convert all dashes/underscores into separator
        $flip = $separator == '-' ? '_' : '-';

        $title = preg_replace('![' . preg_quote($flip) . ']+!u', $separator, $title);

        // Remove all characters that are not the separator, letters, numbers, or whitespace.
        $title = preg_replace('![^' . preg_quote($separator) . '\pL\pN\s]+!u', '', mb_strtolower($title));

        // Replace all separator characters and whitespace by a single separator
        $title = preg_replace('![' . preg_quote($separator) . '\s]+!u', $separator, $title);

        return trim($title, $separator);
    }

    public function getBase64Decode($value)
    {
        return base64_decode(str_pad(strtr($value, '-_', '+/'), strlen($value) % 4, '=', STR_PAD_RIGHT));
    }

    public function getVariableByGet($var, $decrypt = true)
    {
        return (isset($_GET[$var]) ? (!empty($_GET[$var]) ? ($decrypt == true ? $this->getBase64Decode($_GET[$var]) : $_GET[$var]) : null) : null);
    }

    public function getVariableByPost($var)
    {
        return (isset($_POST[$var]) ? (!empty($_POST[$var]) ? $_POST[$var] : null) : null);
    }

    public function getLimitedCardText($text, $len)
    {
        return (strlen($text) > $len ? substr($text, 0, $len) : $text);
    }

    public function showHighlight($plano)
    {
        return ($plano == 3 ? "<p class=\"destaqueP\">Destaque</p>" : "");
    }

    public function dropSessionLogin()
    {
        (new Session())->killAll()->killCookie("_seqauthhash", "/", DOMAINCOOKIE)->killCookie("codigo", "/", DOMAINCOOKIE);
    }

    public function getLinkFull()
    {
        return $this->getLinkDomain() . $_SERVER['REQUEST_URI'];
    }

    public function forceHttpLink($value)
    {
        if (strpos(strtolower($value), "http") !== 0) {
            $value = "http://" . $value;
        }
        return $value;
    }

    public function getLinkDomain()
    {
        if (strlen(strpos(strtolower($_SERVER['SERVER_NAME']), "www")) > 0) {
            return "http://" . $_SERVER['SERVER_NAME'];
        }
        return "http://www." . $_SERVER['SERVER_NAME'];
    }

    /*
     * getServeAddr
     * Retorna o IP publico do servidor remoto
     */
    public function getServerAddr()
    {
        return $_SERVER['SERVER_ADDR'];
    }

    /*
     * getServeAddr
     * Retorna o IP publico do servidor remoto
     */
    public function getIpAddress()
    {
        return $_SERVER['REMOTE_ADDR'];
    }

    /*
     * getRemoteAddr
     * Retorna o IP de conexão do cliente
     */
    public function getRemoteAddr()
    {
        return $_SERVER['REMOTE_ADDR'];
    }

    public function getCurrentPath()
    {
        $str = "http://" . $_SERVER['SERVER_NAME'];
        $arr = explode("/", $_SERVER['SCRIPT_NAME']);
        for ($i = 0; $i < getCounter($arr) - 1; $i++) {
            $str .= $arr[$i] . "/";
        }
        return $str;
    }

    // Obtem primeira palavra da Frase com Primeira Maiúscula
    public function firstWordOfSentence($value)
    {
        return ucfirst(explode(" ", $value)[0]);
    }

    /**
     * @return array;
     */
    public function explodeNoEmptyValue($string, $delimiter = ",")
    {
        $arr = explode($delimiter, $string);
        $arr_n = array();
        foreach ($arr as $key => $value) {
            if ($value !== "") {
                $arr_n[] = trim($value);
            }
        }

        return $arr_n;
    }

    /**
     * @return string
     * part of string
     */
    public function getPartOfString($string, $part = 0, $delimiter = ",", $else = "")
    {

        $string = (string) $string;

        $arr = explode($delimiter, $string);
        $arr_n = array();
        foreach ($arr as $key => $value) {
            if ($value !== "") {
                $arr_n[] = trim($value);
            }
        }

        return (!isset($arr_n[$part]) || empty($arr_n[$part]) ? $else : $arr_n[$part]);
    }

    public function getDomain()
    {
        return $_SERVER['SERVER_NAME'];
    }

    public function getSelectedCategory($arrCatPrest, $id)
    {
        foreach ($arrCatPrest as $key => $char) {
            if ($char->idcategoria == $id) {
                return "checked=\"checked\"";
            }
        }
    }

    /**
     * Validacao de data formato brasileiro
     * @param $string 00/00/0000
     */
    public function validateData($string)
    {
        return preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $string);
    }

    /**
     * Validacao de data formato americano
     * @param $string needs be 0000-00-00
     */
    public function validateAmericanData($string)
    {
        return preg_match('/^\d{4}\-\d{1,2}\-\d{1,2}$/', $string);
    }

    /**
     * Validacao da existencia da data
     * @param $string 00/00/0000
     */
    public function checkData($string)
    {

        if ($this->validateData($string)) {

            $data = explode("/", $string);
            // fatia a string $dat em pedados, usando / como referência
            $d = $data[0];
            $m = $data[1];
            $y = $data[2];

            // verifica se a data é válida!
            // 1 = true (válida)
            // 0 = false (inválida)
            if (!checkdate($m, $d, $y)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Validacao da existencia da data
     * @param $string 00/00/0000
     */
    public function checkAmericanData($string)
    {

        if ($this->validateAmericanData($string)) {

            $data = explode("-", $string);
            // fatia a string $dat em pedados, usando / como referência
            $y = $data[0];
            $m = $data[1];
            $d = $data[2];

            // verifica se a data é válida!
            // 1 = true (válida)
            // 0 = false (inválida)
            if (!checkdate($m, $d, $y)) {
                return false;
            }
        }

        return true;
    }

    public function getDate($format = 'Y-m-d', $timestamp = null)
    {

        if (is_null($timestamp)) {
            $timestamp = time();
        }

        return date($format, $timestamp);
    }

    public function getCurrentMinute()
    {
        return $this->getDate('i');
    }

    public function getCurrentHour()
    {
        return $this->getDate('H');
    }

    public function getCurrentDay()
    {
        return $this->getDate('d');
    }

    public function getCurrentMonth()
    {
        return $this->getDate('m');
    }

    public function getCurrentYear()
    {
        return $this->getDate('Y');
    }

    /**
     * Get current data from parametters day informed
     * @param $day may be negative(-) or positive(+)
     */
    public function getCurrentDate($day = 0)
    {
        return $this->getDate('Y-m-d', strtotime($day . " day"));
    }

    public function getCurrentTime()
    {
        return $this->getDate('H:i:s');
    }

    public function getFormatedFromAmericandDate($americ_data, $format = 'Y-m-d')
    {

        return date($format, strtotime($americ_data));

    }

    public function setQuotationMarkToDb($value)
    {
        //********* nao precisa mais usar, pois a classe query ja foi ajustada
        return (empty($value) ? null : "'" . $value . "'");
    }

    public function getOnlyHourFromTime($hour)
    {
        $dt = explode(':', $hour);
        return preg_replace("/[^0-9]/", "", $dt[0]);
    }

    // 28 de Setembro de 2024
    public function getCurrentPtDateInFull($day = 0)
    {
        $dt = explode("-", $this->getDate('Y-m-d', strtotime($day . " day")));
        return $dt[2] . " de " . $this->getMonth($dt[1] - 1) . " de " . $dt[0];

    }

    /**
     * Convert date from 0000-00-00 to 00/00/0000
     */
    public function convertDataToBrasilian($dat, $delemit = '/')
    {
        return Tools::formataDatas($dat, $delemit);
    }

    /**
     * Convert american date from database into brasilian format
     * FROM 0000-00-00 to 00-00-0000
     */
    public static function formataDatas($dat, $new_delemit = '/')
    {
        if (!empty($dat)) {

            if (strpos($dat, $new_delemit) !== false) {
                return $dat;
            }

            $dat = explode('-', $dat);
            return $dat[2] . $new_delemit . $dat[1] . $new_delemit . $dat[0];
        }
        return "";
    }

    // troca 00/00/0000 to 0000/00/00
    public static function convertDataToDb($string, $delemit_from = '/', $delemit_to = '-')
    {

        if (trim($string) != "") {
            if (strpos($string, $delemit_from) !== false) {
                $string = explode($delemit_from, $string);
                return $string[2] . $delemit_to . $string[1] . $delemit_to . $string[0];
            }
        }
        return $string;
    }

    public static function formataDatasToBd($dat)
    {
        if (strlen(trim($dat)) != 0) {
            $dat = explode('-', $dat);
            return $dat[0] . "-" . $dat[1] . "-" . $dat[2];
        }
        return "null";
    }

    public function setNewSecurityPassword($pass)
    {
        return substr(strtoupper(sha1($pass)), 0, 30);
    }

    public function setSessionLogin($arr = null)
    {
        $_SESSION['login'] = $arr;
    }

    public function getSessionLogin($prop = "")
    {

        if (isset($_SESSION['login'])) {

            if ($prop == "") {
                return $_SESSION['login'];
            }

            foreach ($_SESSION['login'] as $key => $value) {

                $value = (array) $value;

                if ($prop == $key) {
                    return $value[$prop];
                }
            }
        }
        return "";
    }

    public function setSessionLoginAgente($arr = null)
    {
        $_SESSION['loginAgente'] = $arr;
    }

    public function getLoginValidade()
    {
        //return (isset($_SESSION['login']) ? $_SESSION['login'] : false);
        return ($_SESSION['login'] ?? false);
    }

    public function getLoginAgenteValidade()
    {
        //return (isset($_SESSION['loginAgente']) ? $_SESSION['loginAgente'] : false);
        return ($_SESSION['loginAgente'] ?? false);
    }

    public function getCompressedText($html)
    {
        $temp = preg_replace('/\s+/', ' ', $html);
        //echo preg_replace('/((if\s)+[(])+/', '\r\n if (', $temp);
        //$temp = str_replace("if (", "\r\n if (", $temp);
        //$temp = str_replace("return ", "\r\n return ", $temp);
        //$temp = preg_match('/(if)+([\s]+[(]+)+/', $temp, $match);
        //print_r($match);
        //echo trim(preg_replace('/\n|\r|\t|/','',$html));
        return trim($temp);
    }

    public function phpVersionDir()
    {
        return "php" . $this->getPart($this->cleanTexts(phpversion()), 2);
    }

    /**
     * Remove todos os caracteres não numericos, deixando
     * apenas os numéricos.
     *
     * @author Rodriog Werlin
     * @param $value, é o texto com os algarismos numéricos que serão tratados
     * @return se não houver numeros, retorna ZERO
     */
    public function cleanTexts($value)
    {
        return (empty($value) ? "" : preg_replace("/[^0-9]/", "", $value));
    }

    public function justTextNumber($value)
    {
        return (string) preg_replace("/[^a-zA-Z0-9]/", "", $value);
    }

    public function getCompressedHtml()
    {
        $html = ob_get_clean();
        $temp = $this->getCompressedText($html);
        ob_end_flush();
        return $temp;
    }

    /**
     * return list of parameter rows or false else
     */
    protected $arr_parameter_by_key = [];
    public function posicioneParamsByKey($key)
    {
        $parametrosVO = new ParametrosVO();
        $parametrosVO->chave = $key;

        $parametros = new Parametros();
        $parametros->getParametroPorChave($parametrosVO);

        if ($parametros->getCount() > 0) {
            $this->arr_parameter_by_key = $parametros->result;
        }

        return false;
    }

    public function getPosicionedParamByName($name)
    {
        foreach ($this->arr_parameter_by_key as $key => $item) {
            if ($item->parametro == $name) {
                return $value;
            }
        }
        return false;
    }

    /**
     * trás um unico parametro
     * @param $name = nome do parametro
     * @param $home = valor esperado, oque vir diferente disto, a funcao retornará false, se $home nao for informado o
     * sistema trára o valor do parametro
     *
     */
    public function getValParameter($name, $hope = null)
    {
        $parametrosVO = new ParametrosVO();
        $parametrosVO->parametro = $name;

        $parametros = new Parametros();
        $parametros->getParametro($parametrosVO);

        if ($parametros->getCount() > 0) {

            if (!is_null($hope)) {
                return (strtolower($parametros->result[0]->valor) == strtolower($hope));
            }

            return $parametros->result[0]->valor;
        }

        return false;
    }

    /**
     * trás um unico parametro
     * @param $name = nome do parametro
     * sistema trára o valor do parametro, nao havendo conteudo ou nao havendo o paramentro retorna sempre false.
     * havendo parametro e valor, retorna o valor
     */
    public function getValParamForceFalse($name, $exception = false)
    {
        $parametrosVO = new ParametrosVO();
        $parametrosVO->parametro = $name;
        $parametros = new Parametros();
        $parametros->getParametro($parametrosVO);

        $value = false;
        if (isset($parametros->result[0])) {
            $value = ($parametros->result[0]->valor == "" ? false : $parametros->result[0]->valor);
        }
        if ($value == false && $exception) {
            throw new SequenceException("Parametro: " . $name . " nao encontrado, verifique o cadastro de parametros do sistema.");
        }
        return $value;
    }

    /**
     * trás um unico parametro
     * @param $name = nome do parametro
     * sistema trára o valor do parametro, nao havendo conteudo ou nao havendo o paramentro retorna sempre false.
     * havendo parametro e valor, retorna o valor
     */
    public function getUserFunction($name, $exception = false)
    {

        $vo = new FuncoesUsuarioVO();
        $vo->funcname = trim($name);

        $model = new FuncoesUsuario();
        $model->getFuncao($vo);

        if (getCounter($model->result) > 0 && !empty($model->result[0]->valor)) {
            return $model->get("valor");
        }

        if ($exception) {
            throw new SequenceException("Função: " . $name . " nao encontrada, verifique o cadastro de funções de usuário.");
        }

        return false;
    }

    // public function execUserFunction($code)
    // {
    //     //dd($code);
    //     eval("{$code}");
    // }

    /**
     * inclui um novo valor no parametro
     */
    public function setValParameter($name, $value)
    {
        $parametrosVO = new ParametrosVO();
        $parametrosVO->parametro = $name;

        $parametros = new Parametros();
        $parametros->getParametro($parametrosVO);

        if (getCounter($parametros->result) > 0) {

            $parametrosVO = new ParametrosVO();
            $parametrosVO->codparametro = $parametros->get("codparametro");
            $parametrosVO->valor = trim($value);
            $parametrosVO->parametro = $parametros->get("parametro");
            $parametrosVO->tipo = Parametros::TIPO_PARAMETRO;
            $parametrosVO->inativar = $parametros->get("inativar");

            $parametros2 = new Parametros();
            $parametros2->forceFieldsEmpty(true);
            $parametros2->alterarDadosAMF($parametrosVO);

            return true;
        }

        return false;
    }

    public function getValidatePatternFilterBrowser($value)
    {
        //'/^([a-zA-Z0-9_.\-]+)+@([a-zA-Z0-9_.\-]+)+$/';
        $expreg = '/^([a-zA-Z0-9]+)\=([a-zA-Z0-9]+)\;$/';
        if (!preg_match($expreg, trim($value))) {
            return false;
        } else {
            return true;
        }
    }

    /**
     *  @return Value of objetc if it found out informed property.
     */
    public function getObjectElementByProperty($mix, $prop, $mandatory = false)
    {
        $value = null;
        // se for instancia de class
        if ($mix instanceof stdClass) {
            $mix = (array) $mix;
        }
        if (isset($mix[$prop]) && !empty($mix[$prop])) {
            $value = $mix[$prop];
        }

        // valida conteúdo obrigatório
        if ($value == null && $mandatory) {
            throw new SequenceException("É Obrigatória conteúdo na propriedade " . $prop);
        }

        return $value;
    }

    public function getIdHash($value = "")
    {
        if (empty($value)) {
            $value = (time() * mt_rand(0, 500));
        } else {
            $value = md5($value);
        }

        $hashids = new \Hashids\Hashids('Sequenceweb', 20);
        return $hashids->encodeHex($value);
    }

    public function getNumericId($value = 0)
    {
        return mt_rand($value, 999999);
    }

    public function getHash($value)
    {
        return $this->getIdHash($value);
    }

    /**
     * Get simple code
     */
    public function getSimpleID($value)
    {
        $hashids = new \Hashids\Hashids($value);
        return $hashids->encode(1, 2, 3);
    }

    // ID formado de letras e número
    // ex: 4MGH8T, HGR55R
    public function humanId($l = 6)
    {
        return strtoupper(substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, $l));
    }

    /**
     * Build a new id with pad
     */
    public function getPadedId($input, $pad_string, $pad_length = 6, $first_input = "", $pad_type = STR_PAD_LEFT)
    {
        return $first_input . str_pad($input, $pad_length, $pad_string, $pad_type);
    }

    // password encrypt
    public function encrypt($str, $salt = 10)
    {
        return crypt($str, $salt);
    }

    public function getValueFromArray($arr, $var, $req = false, $msgException = null)
    {
        if ((isset($arr[$var]) ? (!empty($arr[$var]) ? $arr[$var] : null) : null) == null) {
            if ($req) {
                if ($msgException == null) {
                    $msgException = "O campo " . $var . " precisa ser preenchido";
                }
                $sequenceException = new SequenceException($msgException);
                throw $sequenceException;
            } else {
                return null;
            }
        } else {
            return $arr[$var];
        }
    }

    public function getVal(array $arr_dt, $prop, $mandatory = false)
    {

        $n_value = "";

        foreach ($arr_dt as $key => $value) {
            if (trim($key) == trim($prop)) {
                $n_value = $value;
                break;
            }
        }

        if ($mandatory && $n_value == "") {
            throw new SequenceException("Propriedade (" . $prop . ") nao encontrado no array");
        }

        return $n_value;
    }

    /**
     * @param $mix array ou objeto instanciado
     * @param $arr_prop um arry de propriedades que serao validadas
     */
    public function mandatoryProp($mix, array $arr_prop, $msg = "")
    {

        if (gettype($mix) == 'object') {
            $mix = (array) $mix;
        }

        if (gettype($mix) == 'array') {
            foreach ($arr_prop as $key => $value) {
                if (!isset($mix[$value]) || (empty($mix[$value]))) {
                    if ($msg == "") {
                        $msg = "Propriedade: " . $value . " nao pode esta vazia";
                    }
                    throw new SequenceException($msg);
                }
            }
        }
    }

    /**
     * Just return a single property from array
     */
    public function getProp(array $array, $prop, $index = 0, $throwable = true)
    {

        if (isset($array[$index]) && property_exists($array[$index], $prop)) {
            return $array[$index]->$prop;
        } else {
            if ($throwable) {
                throw new SequenceException("Nao foi encontrado propriedade: " . $prop);
            }

            return null;
        }
    }

    /**
     * ESTE METODO TRATA TAMBEM O INDICE, SE NAO HOUVER RETORNA NULO
     * @param $arrDt array de objeto ou dimenssional
     * @param $index indice ou linha do array
     * @param $prop nome da propriedade
     * @param $mandatory whether or not required
     * @param $default default value to return if tit is null
     */
    public function getPropFromArray(array $arrDt, $index, $prop = null, $mandatory = false, $default = null)
    {
        $newValue = null;
        $found = false;
        if (getCounter($arrDt) > 0 && isset($arrDt[$index])) {
            if ($prop) {
                foreach ($arrDt[$index] as $key => $value) {
                    if (strtolower($key) == strtolower($prop)) {

                        if (is_object($arrDt[$index])) {
                            $newValue = trim($arrDt[$index]->$prop);
                        } else {
                            $newValue = $arrDt[$index][$prop];
                        }

                        $found = true;
                        break;
                    }
                }
                if ($found == false) {
                    throw new SequenceException("Propriedade (" . $prop . ") nao encontrado no array");
                }
            } else {
                // nao havendo propriedade, trará todasz
                // as propriedades do indice
                $newValue = $arrDt[$index];
            }
        }

        // if mandatory and $value is null throw exception
        if ($mandatory && empty($newValue)) {
            if ($default != null) {
                // se houver valor default
                // traga o default e ignore o erro
                $newValue = $default;
            } else {
                throw new SequenceException("Propriedade (" . $prop . ") é obrigatório um valor.");
            }
        }
        return $newValue;
    }

    public function getPad($input, $pad_length, $pad_string, $pad_type = STR_PAD_LEFT)
    {
        return str_pad($input, $pad_length, $pad_string, $pad_type);
    }

    public function getNoNumberAddress($value)
    {
        return empty($value) ? 's/n' : $value;
    }

    public function formatNumberToDashboard($value)
    {
        return number_format($value, 0, " ", ".");
    }

    /**
     * Returna formatacao monetaria sem vírgula
     * ex: 99999.99
     */
    public function getStrNumberFormat($value, $ret_empty = false, $decimal = 2)
    {
        $val = number_format((float) $value, $decimal, '.', '');
        if ($ret_empty == true) {
            return (str_pad("0.", $decimal + 2, 0, STR_PAD_RIGHT) == $val ? '' : $val);
        }
        return $val;
    }

    /**
     * Returna formatacao monetaria contendo vírgula, forçando uma quantidade de decimais específica.
     * * ex: 99,999.99
     */
    public function getCurrencyFormat($value, $ret_empty = false, $decimal = 2)
    {
        $val = number_format((float) $value, $decimal, ',', '.');
        if ($ret_empty == true) {
            return (str_pad("0,", $decimal + 2, 0, STR_PAD_RIGHT) == $val ? '' : $val);
        }
        return $val;
    }

    public function getCurrencyPrefix()
    {
        return CURRENCY_PREFIX;
    }

    // troca 99.999,99 to 99999.99
    // when 99.00
    public function convertNumberToDb($string)
    {

        if (strpos($string, ",") !== false) {
            $string = str_replace(".", "", $string);
            $string = str_replace(",", ".", $string);
        }

        return $string;
    }

    /*
     * Controles para email marketing
     */

    //  $reativar =
    public function getResourceEmail($domain, $base, $file, $lg, $cdnew, $cdml = null, $cdnw = null)
    {
        $strnew = $this->forceHttpLink($domain) . DIRECTORY_SEPARATOR . $base . $file . "?lg=" . $this->setBase64Encode($lg);
        $strnew .= "&cdnew=" . $this->setBase64Encode($cdnew);
        if ($cdml) {
            $strnew .= "&cdml=" . $this->setBase64Encode($cdml);
        }
        if ($cdnw) {
            $strnew .= "&cdnw=" . $this->setBase64Encode($cdnw);
        }
        return $strnew;
    }

    /*
     * Controles para email marketing
     */

    //  $reativar =
    public function getRouteNews($domain, $base, $file, $lg, $hash)
    {
        return $this->forceHttpLink($domain) . DIRECTORY_SEPARATOR . $base . $file . DIRECTORY_SEPARATOR . $this->setBase64Encode($lg) . DIRECTORY_SEPARATOR . $hash;
    }

    /*
     * Controles para email marketing com rotas
     */

    //  $reativar =
    public function getResourceMailSubscribeForRoute($domain, $base, $route, $lg, $cdml)
    {

        $strnew = $this->forceHttpLink($domain) . DIRECTORY_SEPARATOR . $base . $route . DIRECTORY_SEPARATOR . $this->setBase64Encode($lg);
        $strnew .= DIRECTORY_SEPARATOR . $this->setBase64Encode($cdml);
        return $strnew;
    }

    /*
     * Controles para monitor de email marketing com rotas
     */
    public function getResourceMailMonitorForRoute($domain, $base, $route, $lg, $hash)
    {
        $strnew = $this->forceHttpLink($domain) . DIRECTORY_SEPARATOR . $base . $route . DIRECTORY_SEPARATOR . $this->setBase64Encode($lg) . DIRECTORY_SEPARATOR . $hash;
        return $strnew;
    }

    /*
     * Controles para imagens de email marketing com rotas
     */
    public function getImgResourceMailForRoute($domain, $base, $route, $lg, $id, $tm = "gd")
    {
        return $this->forceHttpLink($domain) . DIRECTORY_SEPARATOR . $base . $route . DIRECTORY_SEPARATOR . $this->setBase64Encode($lg) . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $tm;

    }

    public function getImgSourceEmail($domain, $base, $file, $lg, $cdnew, $tm, $cdft)
    {
        $source = $this->forceHttpLink($domain) . DIRECTORY_SEPARATOR . $base . $file . "?";
        $source .= "&lg=" . $this->setBase64Encode($lg);
        $source .= "&cdnew=" . $this->setBase64Encode($cdnew);
        $source .= "&tm=" . $this->setBase64Encode($tm);
        $source .= "&cdft=" . $this->setBase64Encode($cdft) . ".jpg";
        return $source;
    }

    /**
     * seek for the especific value in the string, end then if not found, return hoped return parameter
     */
    public function getSearchedOptions($options, $value = "", $return = true, $else = null)
    {

        if (empty($value) or strpos(strtolower($options), strtolower($value)) === false) {

            return $else;
        }

        // echo $value.PHP_EOL;
        // echo $options.PHP_EOL;
        // exit;

        return $return;
    }

    public function newsCheckLink($text, $route)
    {

        $link_route_monitor = '<a href="' . $route . '?forward=';

        $text = str_replace(array('<a href="'), $link_route_monitor, $text);

        return $text;

    }

    public function paginations($arrDate, $currentpage = null, $countwithoutlimit = null, $limite = null, $offset = null)
    {

        $data = new stdClass();

        $data->paginations = new stdClass();
        $data->paginations->countwithoutlimit = $countwithoutlimit;
        $data->paginations->limit = ($limite < 1 ? 1 : $limite);
        $data->paginations->offset = $offset;
        $data->paginations->pages = [];
        $data->paginations->currentpage = ($currentpage < 1 ? 1 : $currentpage);

        $numpages = 0;
        // controle de paginacao
        if (getCounter($arrDate) > 0 && isset($arrDate[0])) {
            //$data -> paginations = new stdClass();
            //$data -> paginations -> countwithoutlimit = $countWithOutLimit;
            //$data -> paginations -> limit = $limite;
            //$data -> paginations -> offset = $offset;
            //$data -> paginations -> page = [];
            //$data -> paginations -> currentpage = $currentpage;
            $numpages = ceil($data->paginations->countwithoutlimit / $data->paginations->limit);
            for ($i = 0; $i < $numpages; $i++) {
                $data->paginations->pages[] = ($i + 1);
            }
        }

        $data->paginations->numpages = $numpages;

        $data->result = $arrDate;
        return $data;
    }

    public function jsonDecodeTools($str_value)
    {

        //$str_value = TrataCaracteres::EncodingUTF8($str_value);

        $json = json_decode($str_value, false);

        switch (json_last_error()) {
            case JSON_ERROR_NONE:
                //echo $resposta;
                //echo ' - No errors';
                break;
            case JSON_ERROR_DEPTH:
                throw new SequenceException(' JSON - Maximum stack depth exceeded');
                break;
            case JSON_ERROR_STATE_MISMATCH:
                throw new SequenceException(' JSON - Underflow or the modes mismatch');
                break;
            case JSON_ERROR_CTRL_CHAR:
                throw new SequenceException(' JSON - Unexpected control character found.\n' . $str_value);
                break;
            case JSON_ERROR_SYNTAX:
                throw new SequenceException(' JSON - Syntax error, malformed JSON');
                break;
            case JSON_ERROR_UTF8:
                throw new SequenceException(' JSON - Malformed UTF-8 characters, possibly incorrectly encoded');
                break;
            default:
                throw new SequenceException("Unknown error");
                break;
        }
        return $json;
    }

    /**
     * Coleta informaçoes sobre o servidor e devolve ao cliente
     * @param $mixed may be object or array
     * @param $msg mensagem que será enviada ao client
     * @param $success ou falha
     */
    public function getDataResponseClient($mixed, $msg = "ok", $success = true)
    {

        $service = basename($_SERVER['REQUEST_URI']);

        if ($mixed instanceof stdClass) {
            if (!is_null($mixed)) {
                $mixed->mem = memory_get_usage();
                $mixed->time = Utils::getEndTime();
                $mixed->service = $service;
                $mixed->success = $success;
                $mixed->msg = $msg;
            }
        } else {

            if (empty($mixed)) {
                $mixed = array();
            }

            $mixed['mem'] = memory_get_usage();
            $mixed['time'] = Utils::getEndTime();
            $mixed['service'] = $service;
            $mixed['success'] = $success;
            $mixed['msg'] = $msg;
        }

        return $mixed;
    }

    /*
     * Encodifica para json, e retorna erro se houver
     */

    public function jsonEncodeTools($mixed, $option = 0)
    { // return size of memory used
        $json = json_encode($this->getDataResponseClient($mixed), $option);

        switch (json_last_error()) {
            case JSON_ERROR_NONE:
                //echo $resposta;
                //echo ' - No errors';
                break;
            case JSON_ERROR_DEPTH:
                echo ' - Maximum stack depth exceeded';
                break;
            case JSON_ERROR_STATE_MISMATCH:
                echo ' - Underflow or the modes mismatch';
                break;
            case JSON_ERROR_CTRL_CHAR:
                echo ' - Unexpected control character found';
                break;
            case JSON_ERROR_SYNTAX:
                echo ' - Syntax error, malformed JSON';
                echo PHP_EOL;
                echo $resposta;
                break;
            case JSON_ERROR_UTF8:
                echo ' - Malformed UTF-8 characters, possibly incorrectly encoded';
                break;
            default:
                echo ' - Unknown error';
                break;
        }
        return $json;
    }

    public function getDefaultFotosPath($schema, $file = null)
    {
        //return DIR_ROOT . DIRBASE . DIRFOTOS . $schema . DIRECTORY_SEPARATOR . (is_null($file) ? "" : $file);
        return DIRFOTOS . $schema . DIRECTORY_SEPARATOR . (is_null($file) ? "" : $file);
    }

    /**
     * Códigos de erros julgados como erros que resultam em quarentena do
     * e-mail de destinatário.
     */
    public function bounceInoffensiveErrors()
    {
        /*
        Erros (bounces)
        Código    Descrição
        5.0.0    Desconhecido
        5.1.0    Status desconhecido do endereço
        5.1.1    O endereço da caixa de emails especificada não existe
        5.1.2    Servidor de destino não existe ou é incapaz de receber emails
        5.1.3    Endereço de destino é sintaticamente inválido
        5.1.4    Endereço ambíguo
        5.1.5    Endereço de destino válido
        5.1.6    Caixa postal de destino foi removida
        5.1.7    O endereço do remetente é sintaticamente inválido
        5.1.8    Sistema de origem não existe ou é incapaz de receber emails de retorno
        5.2.0    Status desconhecido da caixa de mensagens
        5.2.1    Caixa postal não está aceitando mensagens
        5.2.2    Caixa postal está cheia
        5.2.3    Tamanho da mensagem ultrapassou limite permitido
        5.2.4    Problema com expansão de lista de emails
        5.3.0    Status desconhecido do sistema de emails
        5.3.1    Sistema de emails está cheio
        5.3.2    Sistema não está aceitando mensagens
        5.3.3    Sistema de destino não suporta alguma característica da mensagem
        5.3.4    Mensagem é muito grande para o sistema
        5.3.5    O sistema não está corretamente configurado
        5.4.0    Status desconhecido para a rede
        5.4.1    Sem resposta do servidor
        5.4.2    Conexão ruim incapaz de completar a entrega da mensagem
        5.4.3    Falha de servidor de diretórios
        5.4.4    Incapaz de rotear
        5.4.5    Congestionameno no sistema de emails
        5.4.6    Detectado loop de roteamento
        5.4.7    Tempo para entrega expirou
        5.5.0    Status desconhecido do protocolo
        5.5.1    Comando inválido
        5.5.2    Erro de sintaxe
        5.5.3    Muitos destinatários
        5.5.4    Argumentos inválidos para o comando
        5.5.5    Versão errada do protocolo
        5.6.0    Status desconhecido da mídia
        5.6.1    Mídia não suportada
        5.6.2    É necessária conversão porém esta está proibida
        5.6.3    É necessária conversão porém esta não está disponpivel
        5.6.4    Ocorreu conversão com perda de dados
        5.6.5    Conversão falhou
        5.7.0    Status desconhecido de segurança
        5.7.1    Entrega não autorizada mensagem recusada
        5.7.2    Expansão de lista de emails proibida
        5.7.3    Conversão de segurança requerida porém proibida
        5.7.4    Feature de segurança não suportada
        5.7.5    Falha na criptografia
        5.7.6    Algoritmo de criptografia não suportado
        5.7.7    Falha na integridade da mensagem
        9.9.9    Entrega de mensagem não autorizada
        10.1.0    Limite diário de mensagens para destinatário atingido
        15.1.1    O endereço da caixa de emails especificada não existe
         */
        $arr = array();
        $arr[] = "5.0.0";
        $arr[] = "5.1.0";
        $arr[] = "5.1.1";
        $arr[] = "5.1.2";
        $arr[] = "5.1.3";
        $arr[] = "5.1.4";
        $arr[] = "5.1.5";
        $arr[] = "5.1.6";
        $arr[] = "5.1.7";
        $arr[] = "5.1.8";
        $arr[] = "5.2.0";
        $arr[] = "5.2.1";
        $arr[] = "5.2.2";
        $arr[] = "5.2.3";
        $arr[] = "5.2.4";
        $arr[] = "5.3.0";
        $arr[] = "5.3.1";
        $arr[] = "5.3.2";
        $arr[] = "5.3.3";
        $arr[] = "5.3.4";
        $arr[] = "5.3.5";
        $arr[] = "5.4.0";
        $arr[] = "5.4.1";
        $arr[] = "5.4.2";
        $arr[] = "5.4.3";
        $arr[] = "5.4.4";
        $arr[] = "5.4.5";
        $arr[] = "5.4.6";
        $arr[] = "5.4.7";
        $arr[] = "5.5.0";
        $arr[] = "5.5.1";
        $arr[] = "5.5.2";
        $arr[] = "5.5.3";
        $arr[] = "5.5.4";
        $arr[] = "5.5.5";
        $arr[] = "5.6.0";
        $arr[] = "5.6.1";
        $arr[] = "5.6.2";
        $arr[] = "5.6.3";
        $arr[] = "5.6.4";
        $arr[] = "5.6.5";
        $arr[] = "5.7.0";
        $arr[] = "5.7.1";
        $arr[] = "5.7.2";
        $arr[] = "5.7.3";
        $arr[] = "5.7.4";
        $arr[] = "5.7.5";
        $arr[] = "5.7.6";
        $arr[] = "5.7.7";
        $arr[] = "9.9.9";
        $arr[] = "10.1.0";
        $arr[] = "15.1.1";
        return $arr;
    }

    /**
     * Códigos de erros julgados como erros que resultam em
     * desativação do email.
     */

    public function bounceFatalErrors()
    {
        $arr = array();
        $arr[] = "5.1.0";
        $arr[] = "5.1.1";
        $arr[] = "5.1.2";
        $arr[] = "5.1.3";
        $arr[] = "5.1.5";
        $arr[] = "15.1.1";
        return $arr;
    }

    public function dd($mix)
    {
        die(var_dump($mix));
    }

    /* retorna o link da imagem de forma facil */

    public function getImagens(array $filter_params)
    {

        $obFotoCadastrosVO = new FotosCadastrosVO();
        $obFotoCadastrosVO->codfotocadastro = (int) $this->getObjectElementByProperty($filter_params, "codfotocadastro");
        $obFotoCadastrosVO->codproduto = (int) $this->getObjectElementByProperty($filter_params, "codproduto");
        $obFotoCadastrosVO->codpublicacao = (int) $this->getObjectElementByProperty($filter_params, "codpublicacao");
        $obFotoCadastrosVO->codnewsletter = (int) $this->getObjectElementByProperty($filter_params, "codnewsletter");
        $obFotoCadastrosVO->codloja = (int) $this->getObjectElementByProperty($filter_params, "codloja");
        $obFotoCadastrosVO->fotocapa = 1;
        /*         * ********************
         *  RESGATA PARAMETROS TAMANHOS
         * ******************* */
        $tam = $this->getObjectElementByProperty($filter_params, "tm");
        /*         * ********************
         *  RESGATA PARAMETROS DIMENSSAO
         * ******************* */
        $dm = $this->getObjectElementByProperty($filter_params, "dm");
        //     inicia tratamento de cache para os servicos
        $cacheControl = new CacheControl();
        if (CACHECONTROL == true && $cacheControl->getData($filter_params)) {
            echo $this->jsonEncodeTools($cacheControl->result);
        } else {
            /*             * ********************
             *  RESGATA PARAMETROS
             * ******************* */
            $obFotosCadastros = new FotosCadastros();
            $obFotosCadastros->listarDadosAMF($obFotoCadastrosVO);
            if (getCounter($obFotosCadastros->result) == 0) {
                return false;
            }
            $obFotoCadastrosVO->codfotocadastro = $obFotosCadastros->result[0]->codfotocadastro;
            if (strtolower($tam) == 'gd') {
                $link = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $obFotosCadastros->result[0]->fotogd;
            } elseif (strtolower($tam) == 'pq') {
                $link = DIRFOTOS . ConexaoPadrao::getSchema() . '/' . $obFotosCadastros->result[0]->fotopq;
            } else {
                return false;
            }
            if (!file_exists($link)) {
                return false;
            }
            // trata o redimenssionamento de imagem se necessaario
            if ((int) $dm >= 1) {
                $obImag = new Imagens('imagem', $link);
                $obImag->carregaImagem($dm, $obFotoCadastrosVO->codpublicacao, 'temp', ConexaoPadrao::getSchema());
                $link = $obImag->getDirBaseColagem();
            }
            if (!is_file($link)) {
                return false;
            } else {
                return $link;
            }
        }
    }

    /* retorna o codigo da imagem */

    public function getIdImage(array $filter_params, $capa = 1)
    {

        $obFotoCadastrosVO = new FotosCadastrosVO();
        $obFotoCadastrosVO->codfotocadastro = (int) $this->getObjectElementByProperty($filter_params, "codfotocadastro");
        $obFotoCadastrosVO->codproduto = (int) $this->getObjectElementByProperty($filter_params, "codproduto");
        $obFotoCadastrosVO->codpublicacao = (int) $this->getObjectElementByProperty($filter_params, "codpublicacao");
        $obFotoCadastrosVO->codnewsletter = (int) $this->getObjectElementByProperty($filter_params, "codnewsletter");
        $obFotoCadastrosVO->codloja = (int) $this->getObjectElementByProperty($filter_params, "codloja");
        $obFotoCadastrosVO->fotocapa = $capa;

        /**********************
         *  RESGATA PARAMETROS
         * ******************* */
        $obFotosCadastros = new FotosCadastros();
        $obFotosCadastros->listarDadosAMF($obFotoCadastrosVO);
        if (getCounter($obFotosCadastros->result) == 0) {
            return false;
        }

        return $obFotosCadastros->result[0]->codfotocadastro;

    }

    public function validRetext($text, $input)
    {
        if (strpos($text, $input) === false) {
            return $input;
        }
        return "";
    }

    public function getUnidadeMedida($cod)
    {
        switch ($cod) {
            case '1':
                return 'UN';
                break;
            case '2':
                return 'MT';
                break;
            case '3':
                return 'KG';
                break;
            case '4':
                return 'LT';
                break;
            case '5':
                return 'CJ';
                break;
            default:
                return "";
                break;
        }
    }

    /* empurra uma string para dentro de outra em uma determinada posiçao */

    public function pastStrAfterOf($_content, $_after_text, $_str_new)
    {

        $pos = strpos($_content, $_after_text);

        if ($pos !== false) {

            $pos = ($pos + strlen($_after_text));
            $_content = substr($_content, 0, $pos) . $_str_new . substr($_content, $pos);
        }

        return $_content;
    }

    /**
     * Retorna uma parte da string
     */
    public function getPart($text, $len = 0, $index = 0)
    {

        if ($len > 0) {
            return substr($text, $index, $len);
        }

        return $text;

    }

    public function getContentByXmlTag($str_xml, $tag)
    {

        $tag_ini = "<" . $tag . ">";
        $tag_end = "</" . $tag . ">";

        $pos_ini = strpos($str_xml, $tag_ini);

        if ($pos_ini !== false) {

            $pos_ini = ($pos_ini + strlen($tag_ini));

            $str_xml = substr($str_xml, $pos_ini);

            $pos_end = strpos($str_xml, $tag_end);

            if ($pos_end === false) {

                throw new SequenceException("fechamento da tag '" . $tag . "' não encontrado.");

            }

            //$pos_end = ($pos_end + strlen($tag_end));

            return substr($str_xml, 0, $pos_end);

        }

        return null;

    }

    public function newNotification($content, $titulo = "")
    {

        $notificacoes = new Notificacoes();
        $notificacoes->newNotification($content, $titulo);
    }

    public function getBoolean($value)
    {

        return $this->getSearchedOptions("true-1-t", $value, true, false);
    }

    public function prepareVO($obj, $classVO)
    {
        foreach ($obj as $key => $value) {

            if (property_exists($classVO, $key)) {
                $classVO->$key = (empty($value) ? null : $value);
            }
        }
        return $classVO;
    }

    /**
     * Recebe uma string contendo varios emails separados por ponto e virgula e devolve um array ex:
     *
     * @param rodrigowelin@gmail.com;rodrigowelin@gmail.com;rodrigowelin@gmail.com;
     * @param valida se e um email
     * @param delimitador
     * @return {'name'=>'Rodrigo', 'email'=>'rodrigowelin@gmail.com'},{'name'=>'Anderson', 'email'=>'anderson@gmail.com'}
     */
    public function explodeMail($mailto, $valida_mail = true, $delimiter = ";")
    {

        $arr_email = array();
        $arr_ex = explode($delimiter, $mailto);

        foreach ($arr_ex as $key => $value) {

            if ($value != "" && $this->validaMailPadrao($value)) {

                $arr_names = explode("@", $value, 2);

                $arr_email[] = (object) array('name' => $arr_names[0], 'email' => $value);
            }
        }

        return $arr_email;
    }

    /**
     * Get Name From Mail
     */
    public function explodeEmail($email)
    {
        if (!empty($email)) {
            $arrName = explode("@", $email);
            return ucfirst($arrName[0]);
        }
        return null;
    }

    /**
     * Get manipuled data from Data Base
     */
    public function getManipuledDataFromDB($data, $option = '', $delemit = "/")
    {

        if (!empty($data)) {

            $data = explode('-', $data);
            switch ($option) {
                case 'm-y': // Year and month
                    $data = $data[1] . $delemit . $data[0];
                    break;

                case 'd-m': // day and month
                    $data = $data[2] . $delemit . $data[1];
                    break;

                default:
                    $data = $data[2] . $delemit . $data[1] . $delemit . $data[0];
                    break;
            }

        }

        return $data;

    }

    // funcao que retorna letras para colunas do excel
    public function getLetter($i)
    {

        $arr_letters = array('A', 'B', 'C', 'D', 'E', 'F',
            'G', 'H', 'I', 'J', 'K', 'L',
            'M', 'N', 'O', 'P', 'Q', 'R',
            'S', 'T', 'U', 'V', 'W', 'X',
            'Y', 'Z');

        $loop = ceil(($i + 1) / getCounter($arr_letters));

        if ($loop <= 1) {
            return $arr_letters[$i];
        }

        return $this->getLetter($loop - 2) . ""
        . $this->getLetter(($i) - (getCounter($arr_letters) * ($loop - 1)));
    }

    /**
     * Get the MIME type for a file extension.
     * @param string $ext File extension
     * @access public
     * @return string MIME type of file.
     * @static
     */
    public function _mime_types($ext = '')
    {
        $mimes = array('xl' => 'application/excel', 'js' => 'application/javascript', 'hqx' => 'application/mac-binhex40', 'cpt' => 'application/mac-compactpro', 'bin' => 'application/macbinary', 'doc' => 'application/msword', 'word' => 'application/msword', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'xltx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template', 'potx' => 'application/vnd.openxmlformats-officedocument.presentationml.template', 'ppsx' => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow', 'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'sldx' => 'application/vnd.openxmlformats-officedocument.presentationml.slide', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'dotx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template', 'xlam' => 'application/vnd.ms-excel.addin.macroEnabled.12', 'xlsb' => 'application/vnd.ms-excel.sheet.binary.macroEnabled.12', 'class' => 'application/octet-stream', 'dll' => 'application/octet-stream', 'dms' => 'application/octet-stream', 'exe' => 'application/octet-stream', 'lha' => 'application/octet-stream', 'lzh' => 'application/octet-stream', 'psd' => 'application/octet-stream', 'sea' => 'application/octet-stream', 'so' => 'application/octet-stream', 'oda' => 'application/oda', 'pdf' => 'application/pdf', 'ai' => 'application/postscript', 'eps' => 'application/postscript', 'ps' => 'application/postscript', 'smi' => 'application/smil', 'smil' => 'application/smil', 'mif' => 'application/vnd.mif', 'xls' => 'application/vnd.ms-excel', 'ppt' => 'application/vnd.ms-powerpoint', 'wbxml' => 'application/vnd.wap.wbxml', 'wmlc' => 'application/vnd.wap.wmlc', 'dcr' => 'application/x-director', 'dir' => 'application/x-director', 'dxr' => 'application/x-director', 'dvi' => 'application/x-dvi', 'gtar' => 'application/x-gtar', 'php3' => 'application/x-httpd-php', 'php4' => 'application/x-httpd-php', 'php' => 'application/x-httpd-php', 'phtml' => 'application/x-httpd-php', 'phps' => 'application/x-httpd-php-source', 'swf' => 'application/x-shockwave-flash', 'sit' => 'application/x-stuffit', 'tar' => 'application/x-tar', 'tgz' => 'application/x-tar', 'xht' => 'application/xhtml+xml', 'xhtml' => 'application/xhtml+xml', 'zip' => 'application/zip', 'mid' => 'audio/midi', 'midi' => 'audio/midi', 'mp2' => 'audio/mpeg', 'mp3' => 'audio/mpeg', 'mpga' => 'audio/mpeg', 'aif' => 'audio/x-aiff', 'aifc' => 'audio/x-aiff', 'aiff' => 'audio/x-aiff', 'ram' => 'audio/x-pn-realaudio', 'rm' => 'audio/x-pn-realaudio', 'rpm' => 'audio/x-pn-realaudio-plugin', 'ra' => 'audio/x-realaudio', 'wav' => 'audio/x-wav', 'bmp' => 'image/bmp', 'gif' => 'image/gif', 'jpeg' => 'image/jpeg', 'jpe' => 'image/jpeg', 'jpg' => 'image/jpeg', 'png' => 'image/png', 'tiff' => 'image/tiff', 'tif' => 'image/tiff', 'eml' => 'message/rfc822', 'css' => 'text/css', 'html' => 'text/html', 'htm' => 'text/html', 'shtml' => 'text/html', 'log' => 'text/plain', 'text' => 'text/plain', 'txt' => 'text/plain', 'rtx' => 'text/richtext', 'rtf' => 'text/rtf', 'vcf' => 'text/vcard', 'vcard' => 'text/vcard', 'xml' => 'text/xml', 'xsl' => 'text/xml', 'mpeg' => 'video/mpeg', 'mpe' => 'video/mpeg', 'mpg' => 'video/mpeg', 'mov' => 'video/quicktime', 'qt' => 'video/quicktime', 'rv' => 'video/vnd.rn-realvideo', 'avi' => 'video/x-msvideo', 'movie' => 'video/x-sgi-movie');
        if (array_key_exists(strtolower($ext), $mimes)) {
            return $mimes[strtolower($ext)];
        }
        return 'application/octet-stream';
    }

    /**
     * Get the MIME type for a file extension.
     * @param string $ext File extension
     * @access public
     * @return string MIME type of file.
     * @static
     */
    public function _ext_mime($ext = '')
    {
        $mimes = array('xl' => 'application/excel', 'js' => 'application/javascript', 'hqx' => 'application/mac-binhex40', 'cpt' => 'application/mac-compactpro', 'bin' => 'application/macbinary', 'doc' => 'application/msword', 'word' => 'application/msword', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'xltx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template', 'potx' => 'application/vnd.openxmlformats-officedocument.presentationml.template', 'ppsx' => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow', 'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'sldx' => 'application/vnd.openxmlformats-officedocument.presentationml.slide', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'dotx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template', 'xlam' => 'application/vnd.ms-excel.addin.macroEnabled.12', 'xlsb' => 'application/vnd.ms-excel.sheet.binary.macroEnabled.12', 'class' => 'application/octet-stream', 'dll' => 'application/octet-stream', 'dms' => 'application/octet-stream', 'exe' => 'application/octet-stream', 'lha' => 'application/octet-stream', 'lzh' => 'application/octet-stream', 'psd' => 'application/octet-stream', 'sea' => 'application/octet-stream', 'so' => 'application/octet-stream', 'oda' => 'application/oda', 'pdf' => 'application/pdf', 'ai' => 'application/postscript', 'eps' => 'application/postscript', 'ps' => 'application/postscript', 'smi' => 'application/smil', 'smil' => 'application/smil', 'mif' => 'application/vnd.mif', 'xls' => 'application/vnd.ms-excel', 'ppt' => 'application/vnd.ms-powerpoint', 'wbxml' => 'application/vnd.wap.wbxml', 'wmlc' => 'application/vnd.wap.wmlc', 'dcr' => 'application/x-director', 'dir' => 'application/x-director', 'dxr' => 'application/x-director', 'dvi' => 'application/x-dvi', 'gtar' => 'application/x-gtar', 'php3' => 'application/x-httpd-php', 'php4' => 'application/x-httpd-php', 'php' => 'application/x-httpd-php', 'phtml' => 'application/x-httpd-php', 'phps' => 'application/x-httpd-php-source', 'swf' => 'application/x-shockwave-flash', 'sit' => 'application/x-stuffit', 'tar' => 'application/x-tar', 'tgz' => 'application/x-tar', 'xht' => 'application/xhtml+xml', 'xhtml' => 'application/xhtml+xml', 'zip' => 'application/zip', 'mid' => 'audio/midi', 'midi' => 'audio/midi', 'mp2' => 'audio/mpeg', 'mp3' => 'audio/mpeg', 'mpga' => 'audio/mpeg', 'aif' => 'audio/x-aiff', 'aifc' => 'audio/x-aiff', 'aiff' => 'audio/x-aiff', 'ram' => 'audio/x-pn-realaudio', 'rm' => 'audio/x-pn-realaudio', 'rpm' => 'audio/x-pn-realaudio-plugin', 'ra' => 'audio/x-realaudio', 'wav' => 'audio/x-wav', 'bmp' => 'image/bmp', 'gif' => 'image/gif', 'jpeg' => 'image/jpeg', 'jpe' => 'image/jpeg', 'jpg' => 'image/jpeg', 'png' => 'image/png', 'tiff' => 'image/tiff', 'tif' => 'image/tiff', 'eml' => 'message/rfc822', 'css' => 'text/css', 'html' => 'text/html', 'htm' => 'text/html', 'shtml' => 'text/html', 'log' => 'text/plain', 'text' => 'text/plain', 'txt' => 'text/plain', 'rtx' => 'text/richtext', 'rtf' => 'text/rtf', 'vcf' => 'text/vcard', 'vcard' => 'text/vcard', 'xml' => 'text/xml', 'xsl' => 'text/xml', 'mpeg' => 'video/mpeg', 'mpe' => 'video/mpeg', 'mpg' => 'video/mpeg', 'mov' => 'video/quicktime', 'qt' => 'video/quicktime', 'rv' => 'video/vnd.rn-realvideo', 'avi' => 'video/x-msvideo', 'movie' => 'video/x-sgi-movie');
        return array_search(strtolower($ext), $mimes);
    }

    /**
     * Map a file name to a MIME type.
     * Defaults to 'application/octet-stream', i.e.. arbitrary binary data.
     * @param string $filename A file name or full path, does not need to exist as a file
     * @return string

     */
    public function filenameToType($filename)
    {
        // In case the path is a URL, strip any query string before getting extension
        $qpos = strpos($filename, '?');
        if (false !== $qpos) {
            $filename = substr($filename, 0, $qpos);
        }
        $pathinfo = $this->mb_pathinfo($filename);
        return $this->_mime_types($pathinfo['extension']);
    }

    /**
     * Multi-byte-safe pathinfo replacement.
     * Drop-in replacement for pathinfo(), but multibyte-safe, cross-platform-safe, old-version-safe.
     * Works similarly to the one in PHP >= 5.2.0
     * @link http://www.php.net/manual/en/function.pathinfo.php#107461
     * @param string $path A filename or path, does not need to exist as a file
     * @param integer|string $options Either a PATHINFO_* constant,
     *      or a string name to return only the specified piece, allows 'filename' to work on PHP < 5.2
     * @return string|array

     */
    public function mb_pathinfo($path, $options = null)
    {
        $ret = array('dirname' => '', 'basename' => '', 'extension' => '', 'filename' => '');
        $pathinfo = array();
        if (preg_match('%^(.*?)[\\\\/]*(([^/\\\\]*?)(\.([^\.\\\\/]+?)|))[\\\\/\.]*$%im', $path, $pathinfo)) {
            if (array_key_exists(1, $pathinfo)) {
                $ret['dirname'] = $pathinfo[1];
            }
            if (array_key_exists(2, $pathinfo)) {
                $ret['basename'] = $pathinfo[2];
            }
            if (array_key_exists(5, $pathinfo)) {
                $ret['extension'] = $pathinfo[5];
            }
            if (array_key_exists(3, $pathinfo)) {
                $ret['filename'] = $pathinfo[3];
            }
        }
        switch ($options) {
            case PATHINFO_DIRNAME:
            case 'dirname':
                return $ret['dirname'];
            case PATHINFO_BASENAME:
            case 'basename':
                return $ret['basename'];
            case PATHINFO_EXTENSION:
            case 'extension':
                return $ret['extension'];
            case PATHINFO_FILENAME:
            case 'filename':
                return $ret['filename'];
            default:
                return $ret;
        }
    }

    /**
     * Return base name from file name, and the file does not needs to exists
     */
    public function getBaseName($file_name)
    {

        $arr_exp = explode('.', $file_name);
        unset($arr_exp[getCounter($arr_exp) - 1]);

        return trim(implode(".", $arr_exp));

    }

    /**
     * Get base 64 and sabe temporary like file
     */
    public function compressFiles(array $arr_file, $comressed_file_name = null)
    {

        $std = new stdClass();
        $std->filename = $comressed_file_name;
        $std->path = '';

        if (empty($std->filename)) {
            $std->filename = $this->generateUniqueName() . ".zip";
        }

        $std->path = trim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($std->filename, DIRECTORY_SEPARATOR);

        if(strtoupper(PHP_OS) == "LINUX"){
            $std->path = DIRECTORY_SEPARATOR . trim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($std->filename, DIRECTORY_SEPARATOR);
        }
        
        $zip = new ZipArchive();
        if ($zip->open($std->path, ZIPARCHIVE::CREATE) == true) {

            foreach ($arr_file as $key => $value) {

                if (file_exists($value['path'])) {

                    if (!$zip->addFile($value['path'], ($value['name'] ?? ''))) {
                        throw new SequenceException("Erro ao adicionar o arquivo");
                    }

                }

            }
        }

        $zip->close();

        return $std;

    }

    /**
     * Get base 64 and sabe temporary like file
     */
    public function saveBase64AsFile($base64)
    {

        $decoded = base64_decode($base64);

        if ($decoded === false) {
            throw new SequenceException("Não foi possivel converter a string base64 recebida: " . substr($base64, 0, 100) . " ...");
        }

        $name = $this->generateUniqueName();

        $file_path = DIRECTORY_SEPARATOR . trim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($name, DIRECTORY_SEPARATOR);

        // verifica se já existe um arquivo com o mesmo nome,
        // que irá inibir a possibilidade de subscrever o arquivo
        if (file_exists($file_path)) {
            throw new SequenceException("Arquivo já existe {$file_path} e não pode ser sobrescrito");
        }

        file_put_contents($file_path, $decoded);

        if (!file_exists($file_path)) {
            throw new SequenceException("Arquivo não existe em " . $file_path);
        }

        $fileClass = new FileClass($file_path);
        $fileClass->setName($name);

        if ($fileClass->getExtension() === false) {
            throw new SequenceException("Não foi encontrado opcoes de mime tipe para este file, verifique FileKit, extensions");
        }

        return $fileClass;
    }

    public function saveFileFromUrl($url)
    {

        $name = $this->generateUniqueName();

        $file_path = DIRECTORY_SEPARATOR . trim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($name, DIRECTORY_SEPARATOR);

        // verifica se já existe um arquivo com o mesmo nome,
        // que irá inibir a possibilidade de subscrever o arquivo
        if (file_exists($file_path)) {
            throw new SequenceException("Arquivo já existe {$file_path} e não pode ser sobrescrito");
        }

        if (!file_put_contents($file_path, file_get_contents($url))) {
            throw new SequenceException("Arquivo não pode ser baixado ");
        }

        if (!file_exists($file_path)) {
            throw new SequenceException("Arquivo não existe em " . $file_path);
        }

        $fileClass = new FileClass($file_path);
        $fileClass->setName($name);

        if ($fileClass->getExtension() === false) {
            throw new SequenceException("Não foi encontrado opcoes de mime tipe para este file, verifique FileKit, extensions");
        }

        return $fileClass;
    }

    /**
     * Check if there is uploaded file exist request header
     * @return true if YES, there's any file, else false
     */
    public function checkAnyUploadedFileExists($file_session)
    {

        if (isset($_FILES[$file_session]) === false) {
            return false;
        }

        if (!file_exists($_FILES[$file_session]['tmp_name']) || !is_uploaded_file($_FILES[$file_session]['tmp_name'])) {
            return false;
        }

        return true;
    }

    /**
     * Check if there is any type like setted
     * @param $arr_types_allowed = array('jpg','jpeg','png' )
     */
    public function checkAllowedFileType(array $arr_types_allowed, $type)
    {

        foreach ($arr_types_allowed as $key => $value) {
            if (in_array($value, array($type))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Generate alatory name for new file
     */
    public function generateUniqueName()
    {

        //return sha1(mktime(0, 0, 0, 0, 0, 0) * mt_rand(0, 500));
        // para casos em que várias requisições são feitas no mesmo instante
        return sha1(mktime(0, 0, 0, 0, 0, 0) + round(microtime(true) * 1000) * mt_rand(0, 500));
    }

    /**
     * Retorna bytes com base no ini do php
     * @param $size_str string 2M, 8G, etc...
     */
    public function return_bytes($size_str)
    {
        switch (substr($size_str, -1)) {
            case 'M':
            case 'm':
                return (int) $size_str * 1048576;
            case 'K':
            case 'k':
                return (int) $size_str * 1024;
            case 'G':
            case 'g':
                return (int) $size_str * 1073741824;
            default:
                return $size_str;
        }
    }

    /**
     * Check if there any file less than param or get_ini();
     * @param $max_size = 2M or null to get_ini max_file_size
     */
    public function checkFileSize($size, $max_size = null)
    {

        //ini_set('upload_max_filesize', '5K');

        if ($max_size == null) {
            $max_size = ini_get('upload_max_filesize');
        }

        $max_size = $this->return_bytes($max_size);

        $total = 0;
        // se for array, some todos os size dos arquivos enviado;
        if (is_array($size)) {
            foreach ($size as $key => $value) {
                $total += $value;
            }
        } else {
            $total += $size;
        }

        if ($total >= $max_size) {
            return false;
        }

        return true;
    }

    /**
     * Checa se o nome no cadastro possui caracteres estranhos e excesso de espaços
     * VEr depois para melhorar aplicação!!! URGENTE
     */
    public function checkName($name)
    {

        /** Remover espaço no começo e final de arquivo * */
        $name = trim($name);

        /** Caracteres estranhos * */
        // $regex = "/^[A-Z][a-z]+([ ][A-Z][a-z]+)*$/";

        /** Verifica a ocorrência * */
        /** Basicamente testamos se o nome possui muitos espaços, caracteres estranhos, números e tamanho menor que 5 caracteres. */
        //preg_match($regex, $name) &&
        if (strlen($name) > 5) {
            return true;
        } else {
            return false;
        }
    }

    /** Checa a origem de um novo cadastro
     * Se for 1 deve retornar Sequence
     * Se for 2 API
     * Por padrão é definido o valor 2 e por isso, não precisa testar se é null
     *
     * Comentado dia 12/02/2019
     */
    // public function checkOrigem(CadastrosVO $dados)
    // {

    //     if ($dados->origem == 1) {
    //         return 1;
    //     } else {
    //         return 2;
    //     }
    // }

    /**
     * remove a barra / do final do diretório
     * ex: fotos/
     * fotos
     */
    public function stripLastSlaches($dir)
    {

        if (substr($dir, strlen($dir) - 1) == "/") {
            $dir = substr($dir, 0, strlen($dir) - 1);
        }

        return $dir;

    }

    // utilizar para sortear um dado período / valor entre
    // $min e $max
    public function shuffleNumbers($min = 1, $max = null)
    {

        return rand($min, $max);

    }

    public function setWhaitFor($seconds = 10)
    {
        sleep($seconds);
    }

    /**
     * Midias Sociais da loja
     */
    public function checkMidias($lojas)
    {

        $icons_social = false;

        if (!empty($lojas->get("facebook"))) {
            $icons_social = true;
        }

        if (!empty($lojas->get("canalyoutube"))) {
            $icons_social = true;
        }

        if (!empty($lojas->get("linkedin"))) {
            $icons_social = true;
        }

        if (!empty($lojas->get("instagram"))) {
            $icons_social = true;
        }

        if (!empty($lojas->get("whatsapp"))) {
            $icons_social = true;
        }

        return $icons_social;
    }

    public function getExcel(array $data_rows, $file, $creator, $title = "", $subject = "", $description = "", $keywords = "", $category = "")
    {

        if (getCounter($data_rows) == 0) {
            return $response->withJson(array('msg' => "Nenhum registro encontrado"), 400);
        }

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getProperties()->setCreator($creator)->setTitle($title)->setSubject($subject)->setDescription($description)->setKeywords($keywords)->setCategory($category);

        $row = 0;

        for ($iRow = 0; $iRow < 1; $iRow++) {
            $row += 1;
            $iCol = 0;

            foreach ($data_rows[$iRow] as $key => $value) {
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($this->getLetter($iCol) . $row, $key);
                $iCol++;
            }

        }

        foreach ($data_rows as $item) {
            $row += 1;
            $iCol = 0;

            foreach ($item as $key => $value) {
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($this->getLetter($iCol) . $row, $value);
                $iCol++;
            }

            set_time_limit(120);

        }

        $objPHPExcel->getActiveSheet()->setTitle("excel");
        $objPHPExcel->setActiveSheetIndex(0);

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment;filename="' . $file . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        return $objWriter->save('php://output');
    }

    public function checkIdTable($value, $field)
    {
        return $value == "id" ? $field : $value;
    }

    public function mailer($email, $assunto, $conteudo, $codloja = null, $attachments = array())
    {

        $mailManager = new MailManager();
        return $mailManager->sendFastMail($email, $assunto, $conteudo, $codloja = null, $attachments = array());

    }

    public function prepareSuccessResponseToApi($result = [], $msg = "", $id = 0)
    {
        $data = new stdClass();

//        if (!empty($result)) {
        $data->result = $result;
        //      }

        if (!empty($msg)) {
            $data->msg = $msg;
        }

        if (!empty($id)) {
            $data->id = $id;
        }

        $data->success = true;

        return $data;
    }

    public function prepareErrorResponseToApi($msg)
    {
        $data = new stdClass();
        $data->success = false;
        $data->msg = strip_tags($msg);
        return $data;
    }

    public function paginationsApi($data, $currentPage = null, $total = null, $limit = null)
    {
        $data->paginations = new stdClass();
        $data->paginations->total = (int) $total;
        $data->paginations->limit = ($limit < 1 ? 1 : (int) $limit);
        $data->paginations->currentPage = ($currentPage < 1 ? 1 : (int) $currentPage);

        $numberPages = 0;

        if (isset($data->result) && getCounter($data->result) > 0 && isset($data->result[0])) {
            $numberPages = ceil($data->paginations->total / $data->paginations->limit);
        }

        $data->paginations->numberPages = $numberPages;

        return $data;
    }

    public function getLimitPaginationToApi($limit)
    {
        $maxLimit = API_MAX_RESULTS;
        $defaultLimit = API_DEFAULT_COUNT;

        // Se não tiver limit, fixa no default
        if (is_null($limit)) {
            return $defaultLimit;
        }

        // Se o limit passado ultrapassar o máximo permitido, fixa no máximo permitido
        if ($limit > $maxLimit) {
            return $maxLimit;
        }

        return $limit;
    }

    public function getCurrentPageToApi($page)
    {
        // Se não tem página, retorna a primeira página
        if (is_null($page)) {
            return 1;
        }

        return $page;
    }

    public function whatsappLink($phone, $text = '')
    {
        $link = '';

        if (!empty($phone)) {
            $link = "https://api.whatsapp.com/send?phone=" . $this->cleanTexts($phone) . "&text=" . urlencode($text);
        }

        return $link;
    }

    public function loadUserEnv()
    {

        $dir = DIRUSERS . $this->getSchema() . DIRECTORY_SEPARATOR;

        if (file_exists($dir)) {
            $dotenv = new \Dotenv\Dotenv($dir);
            $dotenv->load();
        }
    }

    public function getEnv($param)
    {
        return getenv($param);
    }

    // GERADOR DE CORES EXADECIMAL ALEATÓRIO
    public function hexRange()
    {

        $hex = array_merge(range(0, 9), range('A', 'F'));

        //$cor = '#';
        $cor = '';
        while (strlen($cor) < 6) {
            $num = rand(0, 15);
            $cor .= $hex[$num];
        }

        return $cor;

    }

    public function checkIsHTML($string)
    {
        return $string != strip_tags($string) ? true : false;
    }

    // Ex: 8C00-E60E-5CCE-109D-109D
    public function compositeToken($chars = 4, $group = 4, $prefix = "")
    {
        $arr_token = [];

        if (!empty($prefix)) {
            $arr_token[] = $prefix;
        }

        for ($i = 0; $i < $group; $i++) {
            # code...
            $arr_token[] = substr(md5($this->generateUniqueName() . ($i + 1)), 0, $chars);
        }

        return strtoupper(implode("-", $arr_token));

        //return strtoupper(substr(md5($this->generateUniqueName() . "1"), 0, $chars) . "-" . substr(md5($this->generateUniqueName() . "2"), 0, $chars) . "-" . substr(md5($this->generateUniqueName() . "3"), 0, $chars) . "-" . substr(md5($this->generateUniqueName() . "4"), 0, $chars));
    }

    public function userViewToPdf(string $resource, array $arr_data_view = null, string $pdf_title = "file")
    {

        $conf = new ConfiguracaoPagina();
        $conf->setMargemEsquerda(10);
        $conf->setMargemDireita(10);
        $conf->setMargemSuperior(10);
        $conf->setMargemInferior(10);

        $gerador = new GeradorDePdf($pdf_title);
        $gerador->escreverPagina(view($resource, $arr_data_view, (new TabelasGenericas())->getUserPath("resources")), null, null, $conf);
        return $gerador;

    }

    public function textToArray(string $text, array $delimiters = ["\n", ":"])
    {

        $arr_lines = [];

        foreach ($delimiters as $key_delim => $value_delim) {

            # code...

            if (getCounter($arr_lines) == 0) {

                $arr_lines = explode($value_delim, $text);

            } else {

                foreach ($arr_lines as $key_line => $value_line) {

                    $arr_sub_line = explode($value_delim, $value_line, 2);

                    foreach ($arr_sub_line as $key_sub => $value_sub) {

                        if (!empty($arr_sub_line[0])) {
                            $arr_lines["_" . $this->createSlug($arr_sub_line[0])] = trim($arr_sub_line[1] ?? "");
                        }
                    }

                }

            }

        }

        return $arr_lines;

    }

    public function viewUser(string $resource, array $arr_data_view = null)
    {
        return view($resource, $arr_data_view, (new TabelasGenericas())->getUserPath("resources"));
    }

    public function getBrowserName()
    {
        $user_agent = $_SERVER['HTTP_USER_AGENT'];

        if (strpos($user_agent, 'Opera') || strpos($user_agent, 'OPR/')) {
            return 'Opera';
        } elseif (strpos($user_agent, 'Edge')) {
            return 'Edge';
        } elseif (strpos($user_agent, 'Chrome')) {
            return 'Chrome';
        } elseif (strpos($user_agent, 'Safari')) {
            return 'Safari';
        } elseif (strpos($user_agent, 'Firefox')) {
            return 'Firefox';
        } elseif (strpos($user_agent, 'MSIE') || strpos($user_agent, 'Trident/7')) {
            return 'Internet Explorer';
        }

        return 'Other';
    }

}
