<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Provide shared functions to load and save XML data files.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-03
*/

/*
  Build the absolute path of an XML file kept in the shared data/ folder.
  Input:  $fileName - file name inside data/, e.g. "items.xml" or "contacts.xml".
  Output: string - absolute path to that file, e.g. .../ikea-hk/data/items.xml.
*/
function xml_data_path($fileName)
{
    // basename() drops any folder part so a caller cannot point outside data/.
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . basename($fileName);
}

/*
  Load one XML data file so a page can read its nodes (e.g. <item> in items.xml).
  Input:  $filePath - absolute path of the XML file (build it with xml_data_path()).
  Output: DOMDocument when the file exists and is well-formed;
          null when the file is missing, empty or broken, so the page can show a message instead of crashing.
*/
function load_xml_file($filePath)
{
    // Refresh PHP's cached file information before checking size.
    clearstatcache(true, $filePath);

    // Stop early when the file does not exist or has no content.
    if (!is_file($filePath) || filesize($filePath) === 0) {
        return null;
    }

    // Collect parser errors internally instead of printing warnings into the page.
    $previous = libxml_use_internal_errors(true);

    $dom = new DOMDocument();
    // Ignore indentation whitespace so saved files can be re-indented cleanly.
    $dom->preserveWhiteSpace = false;
    $loaded = $dom->load($filePath);

    // Discard collected errors and restore the previous error mode.
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    return $loaded ? $dom : null;
}

/*
  Append a child element whose text is escaped automatically, so "&", "<" and ">" in user input cannot break the XML.
  Input:  $dom    - the DOMDocument being edited.
          $parent - DOMElement that receives the new child (e.g. one <enquiry>).
          $name   - tag name of the child, e.g. "name" or "message".
          $value  - raw text, usually from a form field.
  Output: DOMElement - the newly added child element.
*/
function add_text_child(DOMDocument $dom, DOMElement $parent, $name, $value)
{
    $child = $dom->createElement($name);
    // createTextNode() escapes special characters; createElement($name, $value) would not escape "&".
    $child->appendChild($dom->createTextNode((string) $value));
    $parent->appendChild($child);
    return $child;
}

/*
  Safely change one XML data file, for example append a new <enquiry> to contacts.xml.
  The whole read-modify-write runs under an exclusive file lock, so two submissions
  at the same moment cannot overwrite each other or leave half-written XML.
  Input:  $filePath - absolute path of the XML file (build it with xml_data_path()).
          $rootName - root element to create when the file is new or empty, e.g. "enquiries".
          $modify   - function that receives the DOMDocument, edits its nodes and
                      returns true to save, or false to cancel without writing.
  Output: true only after the new XML has been completely written to disk; false otherwise
          (missing folder that cannot be created, file cannot be opened, existing file is broken,
          the change was cancelled, or the write failed).
*/
function update_xml_file($filePath, $rootName, callable $modify)
{
    // Make sure the data/ folder exists before opening the file.
    $folder = dirname($filePath);
    if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
        return false;
    }

    // Mode "c+" opens for reading and writing, creates the file if needed and keeps existing content.
    $handle = fopen($filePath, 'c+');
    if ($handle === false) {
        return false;
    }

    $saved = false;

    // Wait until no other request is using the file.
    if (flock($handle, LOCK_EX)) {
        $content = stream_get_contents($handle);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;

        $previous = libxml_use_internal_errors(true);
        if ($content === false || trim($content) === '') {
            // New or empty file: start from an empty root element.
            $dom->appendChild($dom->createElement($rootName));
            $ready = true;
        } else {
            // Existing file: refuse to continue if it is broken, so earlier records are never wiped.
            $ready = $dom->loadXML($content);
        }
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if ($ready && $modify($dom) === true) {
            $xml = $dom->saveXML();
            // Replace the old content with the new document and push it to disk.
            if ($xml !== false && ftruncate($handle, 0) && rewind($handle)) {
                $written = fwrite($handle, $xml);
                $saved = ($written === strlen($xml)) && fflush($handle);
            }
        }

        flock($handle, LOCK_UN);
    }

    fclose($handle);

    return $saved;
}
