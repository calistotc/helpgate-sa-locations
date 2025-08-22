# HelpGate South African Locations Database

A comprehensive, enhanced database of South African cities, towns, townships, and suburbs optimized for the HelpGate missing persons platform.

> **🌍 Public Repository**: This database is freely available for any South African location-based application under the MIT license.

## 📊 Database Statistics

- **Total Locations**: 12,669
- **Provinces**: 9 (all SA provinces)
- **Data Sources**: dirkstrauss/SouthAfrica + HelpGate enhancements
- **Format**: JSON with GPS coordinates
- **File Size**: ~3MB

### Province Breakdown
| Province | Locations |
|----------|-----------|
| Eastern Cape | 4,545 |
| KwaZulu-Natal | 1,534 |
| Limpopo | 1,506 |
| North West | 1,229 |
| Free State | 1,083 |
| Western Cape | 922 |
| Northern Cape | 714 |
| Mpumalanga | 646 |
| Gauteng | 490 |

## 🎯 Features

- **Location Types**: Cities, towns, townships, suburbs, farms, areas
- **GPS Coordinates**: Latitude/longitude for mapping integration
- **Province Codes**: Official SA province codes (GP, WC, KZN, etc.)
- **Clean Data**: Deduplicated and formatted for consistency
- **Self-Updating**: Designed for feedback loop integration

## 📁 Repository Structure

```
helpgate-sa-locations/
├── README.md                           # This file
├── LICENSE                             # MIT License
├── data/
│   └── sa-locations-helpgate.json      # Main data file (3MB)
├── scripts/
│   └── transform-sa-data.php           # Transformation script
├── original/
│   ├── SouthAfricanCities.json         # Original data
│   └── README-original.md              # Original documentation
└── docs/
    └── integration-guide.md             # Integration instructions
```

## 🚀 Usage

### Load in JavaScript/TypeScript
```javascript
fetch('/data/sa-locations-helpgate.json')
  .then(response => response.json())
  .then(data => {
    // Use data.provinces for location dropdowns
    console.log(`Loaded ${data.totalLocations} locations`);
    console.log(data.provinces.gauteng.locations); // Gauteng cities
  });
```

### Load in PHP
```php
$locations = json_decode(file_get_contents('data/sa-locations-helpgate.json'), true);
foreach ($locations['provinces'] as $provinceKey => $province) {
    echo $province['name'] . ': ' . count($province['locations']) . " locations\n";
}
```

## 📋 Data Format

```json
{
  "version": "2025.1-helpgate",
  "totalLocations": 12669,
  "provinces": {
    "gauteng": {
      "id": 3,
      "name": "Gauteng",
      "code": "GP",
      "locations": [
        {
          "name": "Johannesburg",
          "type": "city",
          "lat": -26.204103,
          "lng": 28.047305,
          "source": "dirkstrauss-original"
        }
      ]
    }
  }
}
```

## 🔄 Integration with HelpGate Forms

This database is specifically designed for the HelpGate platform's location selection needs:

### Missing Persons Form
```typescript
<LocationSelector 
  onLocationChange={(province, location, isOther) => {
    setData('province', province);
    setData('location', location);
    setData('is_other_location', isOther);
  }}
  required={true}
/>
```

### Feedback Loop
When users select "Other location", the system captures:
- Province selected
- Custom location entered
- Form type (missing_person, hijacked_vehicle, etc.)
- User context

This data feeds back into monthly database updates.

## 🛠 Development

### Regenerate Data
```bash
cd helpgate-sa-locations
php scripts/transform-sa-data.php
```

### Validate Data
```bash
# Check file size and structure
ls -lh data/sa-locations-helpgate.json
jq '.totalLocations' data/sa-locations-helpgate.json
```

## 📜 Data Sources & License

### Original Data
- **Source**: [dirkstrauss/SouthAfrica](https://github.com/dirkstrauss/SouthAfrica)
- **Author**: Dirk Strauss
- **License**: MIT License
- **Data**: 12,675+ South African cities with GPS coordinates

### Enhancements
- **By**: HelpGate Team
- **Additions**: Location type classification, data cleaning, format optimization
- **License**: MIT License (same as original)

## 📈 Version History

- **v2025.1-helpgate**: Initial HelpGate transformation
  - Converted original data to HelpGate format
  - Added location type classification
  - Implemented province standardization
  - Added GPS coordinate precision
  - Prepared for feedback loop integration

## 🤝 Contributing

Found a missing location? Please contribute:

1. **Via HelpGate Platform**: Use "Other location" option in forms
2. **Via GitHub**: Submit an issue or pull request
3. **Via Email**: Contact the HelpGate team

## 📞 Support

For technical questions about this database:
- Create an issue in this repository
- Contact the HelpGate development team
- Reference the original [dirkstrauss/SouthAfrica](https://github.com/dirkstrauss/SouthAfrica) repository

---

**This database transforms the challenge of South African location selection from a major user friction point into a competitive advantage for the HelpGate platform.**