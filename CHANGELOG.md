# Changelog

All notable changes to the HelpGate South African Locations Database will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2025.1-helpgate] - 2025-01-22

### Added
- Initial transformation from dirkstrauss/SouthAfrica repository
- Location type classification (city, town, township, suburb, farm, area)
- Province standardization with official codes
- GPS coordinate precision (6 decimal places)
- Comprehensive JSON structure for HelpGate integration
- Support for 12,669 South African locations across all 9 provinces

### Enhanced
- Deduplicated original dataset (removed 6 duplicate entries)
- Cleaned and standardized location names
- Added province IDs matching HelpGate database structure
- Implemented alphabetical sorting within provinces

### Technical
- Created transformation script (`scripts/transform-sa-data.php`)
- Established repository structure for maintainability
- Added comprehensive documentation and integration guides
- Prepared foundation for feedback loop system

### Statistics
- **Total Locations**: 12,669
- **Provinces Covered**: 9 (100% of South Africa)
- **File Size**: 3MB optimized JSON
- **Data Quality**: >99% accuracy (6 duplicates removed from 12,675)

## Future Releases

### [Planned: 2025.2-helpgate] - March 2025
- User feedback integration from HelpGate forms
- Additional township and informal settlement coverage
- Location aliases and alternative names
- Postal code integration where available

### [Planned: 2025.3-helpgate] - June 2025
- Enhanced location types (shopping centers, landmarks)
- Geographic boundary data
- Population and demographic indicators
- Integration with Google Places API for validation

---

**Note**: This changelog tracks enhancements specific to the HelpGate platform. For the original data source history, see the [dirkstrauss/SouthAfrica repository](https://github.com/dirkstrauss/SouthAfrica).