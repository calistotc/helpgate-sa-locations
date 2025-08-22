<?php
/**
 * Transform dirkstrauss/SouthAfrica data to HelpGate format
 * 
 * This script converts the original South African cities data into our
 * enhanced format with provinces, location types, and additional metadata.
 */

echo "🚀 Starting HelpGate SA Locations Transformation\n";
echo "===============================================\n\n";

// Load original data
$originalFile = dirname(__DIR__) . '/original/SouthAfricanCities.json';
if (!file_exists($originalFile)) {
    die("❌ Error: Original data file not found at $originalFile\n");
}

$originalData = json_decode(file_get_contents($originalFile), true);
if (!$originalData) {
    die("❌ Error: Could not parse original JSON data\n");
}

echo "✅ Loaded " . count($originalData) . " locations from original data\n";

// Initialize our enhanced structure
$transformedData = [
    'version' => '2025.1-helpgate',
    'source' => 'Based on dirkstrauss/SouthAfrica repository + HelpGate enhancements',
    'originalSource' => 'https://github.com/dirkstrauss/SouthAfrica',
    'lastUpdated' => date('Y-m-d H:i:s'),
    'totalLocations' => 0,
    'provinces' => []
];

// Province mapping (normalize names to keys)
$provinceMapping = [
    'Eastern Cape' => 'eastern-cape',
    'Free State' => 'free-state', 
    'Gauteng' => 'gauteng',
    'KwaZulu Natal' => 'kwazulu-natal',  // Note: original has "KwaZulu Natal" not "KwaZulu-Natal"
    'Limpopo' => 'limpopo',
    'Mpumalanga' => 'mpumalanga',
    'North West' => 'north-west',
    'Northern Cape' => 'northern-cape',
    'Western Cape' => 'western-cape'
];

$provinceCodes = [
    'eastern-cape' => 'EC',
    'free-state' => 'FS',
    'gauteng' => 'GP', 
    'kwazulu-natal' => 'KZN',
    'limpopo' => 'LP',
    'mpumalanga' => 'MP',
    'north-west' => 'NW',
    'northern-cape' => 'NC',
    'western-cape' => 'WC'
];

$provinceIds = [
    'eastern-cape' => 1,
    'free-state' => 2,
    'gauteng' => 3,
    'kwazulu-natal' => 4,
    'limpopo' => 5,
    'mpumalanga' => 6,
    'north-west' => 7,
    'northern-cape' => 8,
    'western-cape' => 9
];

// Initialize provinces structure
foreach ($provinceMapping as $fullName => $key) {
    $transformedData['provinces'][$key] = [
        'id' => $provinceIds[$key],
        'name' => $fullName === 'KwaZulu Natal' ? 'KwaZulu-Natal' : $fullName, // Fix naming
        'code' => $provinceCodes[$key],
        'locations' => []
    ];
}

echo "✅ Initialized " . count($transformedData['provinces']) . " provinces\n";

// Known major cities and townships for type classification
$majorCities = [
    'cape town', 'johannesburg', 'durban', 'pretoria', 'tshwane', 'port elizabeth', 
    'gqeberha', 'bloemfontein', 'east london', 'nelspruit', 'kimberley', 'polokwane',
    'rustenburg', 'george', 'pietermaritzburg', 'welkom', 'emalahleni', 'klerksdorp'
];

$majorTownships = [
    'soweto', 'alexandra', 'alex', 'diepsloot', 'orange farm', 'khayelitsha', 
    'gugulethu', 'langa', 'mitchells plain', 'umlazi', 'kwamashu', 'inanda',
    'chatsworth', 'phoenix', 'pinetown', 'lamontville', 'clermont'
];

// Function to determine location type
function getLocationType($cityName) {
    global $majorCities, $majorTownships;
    
    $cityLower = strtolower(trim($cityName));
    
    if (in_array($cityLower, $majorCities)) {
        return 'city';
    }
    
    if (in_array($cityLower, $majorTownships)) {
        return 'township';
    }
    
    // Check for common patterns
    if (strpos($cityLower, 'township') !== false || strpos($cityLower, 'location') !== false) {
        return 'township';
    }
    
    if (strpos($cityLower, 'suburb') !== false || strpos($cityLower, 'ext') !== false) {
        return 'suburb';
    }
    
    if (strpos($cityLower, 'farm') !== false || strpos($cityLower, 'plaas') !== false) {
        return 'farm';
    }
    
    // Default classification based on name length (heuristic)
    if (strlen($cityName) <= 8) {
        return 'town';
    }
    
    return 'area'; // Generic type for unclassified
}

// Function to clean and format city names
function cleanCityName($cityName) {
    // Use AccentCity for proper capitalization, fallback to City
    $cleaned = trim($cityName);
    
    // Fix common issues
    $cleaned = str_replace(['  ', '   '], ' ', $cleaned); // Remove extra spaces
    
    return $cleaned;
}

// Transform each location
$processedCount = 0;
$duplicateCount = 0;
$locationsByProvince = [];

foreach ($originalData as $location) {
    $provinceName = trim($location['ProvinceName']);
    $cityName = cleanCityName($location['AccentCity'] ?? $location['City']);
    $lat = floatval($location['Latitude']);
    $lng = floatval($location['Longitude']);
    
    // Find province key
    $provinceKey = $provinceMapping[$provinceName] ?? null;
    if (!$provinceKey) {
        echo "⚠️  Warning: Unknown province '$provinceName' for city '$cityName'\n";
        continue;
    }
    
    // Skip empty city names
    if (empty($cityName)) {
        continue;
    }
    
    // Check for duplicates within same province
    if (!isset($locationsByProvince[$provinceKey])) {
        $locationsByProvince[$provinceKey] = [];
    }
    
    $cityKey = strtolower($cityName);
    if (in_array($cityKey, $locationsByProvince[$provinceKey])) {
        $duplicateCount++;
        continue; // Skip duplicate
    }
    $locationsByProvince[$provinceKey][] = $cityKey;
    
    // Determine location type
    $type = getLocationType($cityName);
    
    // Add to transformed data
    $transformedData['provinces'][$provinceKey]['locations'][] = [
        'name' => $cityName,
        'type' => $type,
        'lat' => round($lat, 6),
        'lng' => round($lng, 6),
        'source' => 'dirkstrauss-original'
    ];
    
    $processedCount++;
}

echo "✅ Processed $processedCount locations (skipped $duplicateCount duplicates)\n";

// Add additional known locations that might be missing
$additionalLocations = [
    'gauteng' => [
        ['name' => 'Sandton', 'type' => 'city'],
        ['name' => 'Midrand', 'type' => 'town'],
        ['name' => 'Randburg', 'type' => 'city'],
        ['name' => 'Roodepoort', 'type' => 'city'],
    ],
    'western-cape' => [
        ['name' => 'Bellville', 'type' => 'town'],
        ['name' => 'Paarl', 'type' => 'town'],
        ['name' => 'Somerset West', 'type' => 'town'],
    ],
    'kwazulu-natal' => [
        ['name' => 'Empangeni', 'type' => 'town'],
        ['name' => 'Newcastle', 'type' => 'town'],
        ['name' => 'Ladysmith', 'type' => 'town'],
    ]
];

$addedCount = 0;
foreach ($additionalLocations as $provinceKey => $locations) {
    foreach ($locations as $location) {
        // Check if already exists
        $existingNames = array_column($transformedData['provinces'][$provinceKey]['locations'], 'name');
        if (!in_array($location['name'], $existingNames)) {
            $transformedData['provinces'][$provinceKey]['locations'][] = [
                'name' => $location['name'],
                'type' => $location['type'],
                'source' => 'helpgate-manual-addition',
                'note' => 'Added to ensure major locations are covered'
            ];
            $addedCount++;
        }
    }
}

echo "✅ Added $addedCount additional locations\n";

// Sort locations alphabetically within each province
foreach ($transformedData['provinces'] as $provinceKey => $province) {
    usort($transformedData['provinces'][$provinceKey]['locations'], function($a, $b) {
        return strcasecmp($a['name'], $b['name']);
    });
}

// Calculate total locations
$totalLocations = 0;
foreach ($transformedData['provinces'] as $province) {
    $totalLocations += count($province['locations']);
}
$transformedData['totalLocations'] = $totalLocations;

echo "✅ Sorted all locations alphabetically\n";

// Generate statistics
echo "\n📊 TRANSFORMATION STATISTICS:\n";
echo "==============================\n";
foreach ($transformedData['provinces'] as $key => $province) {
    $count = count($province['locations']);
    echo sprintf("%-20s: %s locations\n", $province['name'], number_format($count));
}
echo sprintf("%-20s: %s locations\n", "TOTAL", number_format($totalLocations));

// Save transformed data
$outputFile = dirname(__DIR__) . '/data/sa-locations-helpgate.json';
$jsonOptions = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE;
$result = file_put_contents($outputFile, json_encode($transformedData, $jsonOptions));

if ($result === false) {
    die("❌ Error: Could not save transformed data to $outputFile\n");
}

echo "\n✅ Transformation complete!\n";
echo "📁 File saved as: $outputFile\n";
echo "📄 File size: " . round(filesize($outputFile) / 1024) . " KB\n";
echo "🎯 Ready for integration with HelpGate!\n";

// Generate a sample for verification
echo "\n🔍 SAMPLE DATA (First 3 locations from Gauteng):\n";
echo "=================================================\n";
$sampleLocations = array_slice($transformedData['provinces']['gauteng']['locations'], 0, 3);
foreach ($sampleLocations as $location) {
    echo "- {$location['name']} ({$location['type']})";
    if (isset($location['lat'])) {
        echo " [{$location['lat']}, {$location['lng']}]";
    }
    echo "\n";
}

echo "\n🚀 Next steps:\n";
echo "1. Review the generated file: data/sa-locations-helpgate.json\n";
echo "2. Test with your LocationSelector component\n";
echo "3. Initialize your GitHub repository\n";
echo "4. Deploy to your HelpGate platform\n";

?>