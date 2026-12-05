<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Share XML child lookup and price formatting across catalogue and FAQ pages.
  Group: 1
  Members:
    ZHAO Yuheng   (Student ID: 24545131)
    CAI Peijia    (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-05
*/

/*
  Read the trimmed text of a direct child element inside an XML node.
  Returns an empty string when the child tag is absent.
*/
function catalogue_child_text(DOMElement $parent, string $tagName): string
{
    foreach ($parent->childNodes as $child) {
        if ($child instanceof DOMElement && $child->tagName === $tagName) {
            return trim($child->textContent);
        }
    }
    return '';
}

/*
  Format a numeric HKD price string using IKEA Hong Kong's superscript decimal markup.
  Examples:
    "49.90"   -> <span class="currency">$</span>49<span class="separator">.</span><span class="decimal">9</span>
    "1290.00" -> <span class="currency">$</span>1,290
*/
function format_ikea_price(string $rawPrice): string
{
    if (!is_numeric($rawPrice)) {
        return 'Price unavailable';
    }
    $amount = (float) $rawPrice;
    $formatted = number_format($amount, 2, '.', ',');
    [$whole, $cents] = explode('.', $formatted);
    $decimal = rtrim($cents, '0');

    $html = '<span class="currency">$</span>' . htmlspecialchars($whole, ENT_QUOTES, 'UTF-8');
    if ($decimal !== '') {
        $html .= '<span class="separator">.</span><span class="decimal">'
            . htmlspecialchars($decimal, ENT_QUOTES, 'UTF-8')
            . '</span>';
    }
    return $html;
}
