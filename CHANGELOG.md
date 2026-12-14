# Changelog

All notable changes to this bundle are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow
[Semantic Versioning](https://semver.org/). Until 1.0, a minor version may break the API.

## [Unreleased]

### Added

- `recall:sync` turns routes, Doctrine entities and architecture decision records into review
  cards through a Symfony AI platform, and keeps them in a shared, committed deck.
- Cards are fingerprinted on their source: changed facts are regenerated, removed facts drop their
  cards, and a new card prompt regenerates the deck once.
- Duplicate detection drops new cards that test knowledge already covered by the deck.
- `recall:review` schedules reviews per developer with FSRS, with personal progress kept out of
  version control.
- `FactExtractorInterface` for custom sources of facts, picked up through autoconfiguration.
- The container compiles without a Symfony AI platform: reviewing needs none, and `recall:sync`
  names the missing service when it has a card to write.
