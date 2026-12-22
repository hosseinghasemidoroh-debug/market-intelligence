Database Design
Trading Market Intelligence System
1. Database Principles
- MySQL relational database.
- Referential integrity through foreign keys.
- Explicit normalization.
- No generic polymorphic target references where real foreign keys are possible.
- UTC timestamps.
- Gregorian dates in storage.
- Jalali conversion only in presentation and input/output layers.
- Preserve historical and source information.
- Avoid silent overwrites.
- Use transactions for multi-entity operations.
2. Domain Tables
2.1 Administration
- users
- password_reset_tokens
- sessions
- audit_logs
2.2 Market Structure
- markets
- submarkets
- instruments
- instrument_markets
- instrument_submarkets
2.3 Indicators
- indicators
- indicator_categories
- indicator_category_map
- indicator_custom_field_definitions
- indicator_custom_field_values
2.4 Relationships
- indicator_relationships
- relationship_versions
- relationship_conditions
2.5 Observations and Market Data
- indicator_observations
- observation_revisions
- market_data
2.6 Sources, Events and News
- sources
- events
- news
2.7 Workflow and Integration Foundation
- workflow_definitions
- workflow_runs
- api_clients
- api_client_scopes
- api_request_logs
- notifications
3. Relationship Target Integrity
The indicator_relationships table must use three nullable foreign keys:
- market_id
- submarket_id
- instrument_id
Exactly one target must be populated for each relationship.

A database-level CHECK constraint should enforce this rule where supported.

Each foreign key must reference its actual domain table.

Additional validation must ensure:
- A submarket belongs to a valid market.
- An instrument is associated with the relevant market/submarket when required.
- Historical associations are considered during historical relationship evaluation.
4. Indicator Relationship Fields
Each relationship should support:
- indicator_id
- target level and target foreign key
- coefficient: decimal between -1 and +1
- direction: Direct, Inverse, Neutral
- strength: Weak, Medium, Strong
- time horizon
- resolution mode
- priority
- contextual conditions
- rationale
- status
- valid_from
- valid_until
- created_by
- timestamps
Coefficient and direction must be validated consistently.

Neutral relationships must not be interpreted as positive or negative impacts.
5. Relationship Resolution
Supported modes:
- Inherit
- Override
- Independent
- Combine
The resolution engine must consider:
1. Target specificity.
2. Relationship priority.
3. Validity period.
4. Context conditions.
5. Explicit resolution mode.
6. Conflicting active relationships.
No implicit averaging or additive calculation is permitted.

Unresolved conflicts must be visible and auditable.
6. Temporal Data
The system must distinguish:
- Valid time: when a fact applies in the real world.
- Transaction time: when the system recorded the fact.
Historical revisions must not destroy previous states.

Observations must preserve:
- Original value.
- Observation timestamp.
- Recording timestamp.
- Source.
- Revision history.
- Creator or responsible actor.
Historical queries must be able to reconstruct what the system knew at a specified point in time.
7. Indicator Custom Fields
Custom fields must be dynamically definable.

Each definition must include:
- Name
- Code
- Data type
- Validation rules
- Required/optional status
- Applicable indicator
- Active status
Supported data types should include:
- String
- Integer
- Decimal
- Boolean
- Date
- DateTime
- JSON
Typed definitions and values should be preferred over uncontrolled JSON fields when relational querying and validation are required.
8. Market Data
Market data must be independent of indicator observations.

It must support:
- Instrument
- Source
- OHLC values
- Volume
- Source timestamp
- Recording timestamp
- Data interval
- Revision history where necessary
The system must not fabricate missing values.
9. Sources
Sources must be independent records.

Source credentials, API tokens, and passwords must never be stored in generic source fields.

Integration credentials must use secure configuration or dedicated encrypted credential storage.
10. Events and News
Events represent real-world occurrences.

News represents published content.

A news article does not automatically establish that an event occurred.

Both records must preserve their source and relevant timestamps.
11. API Security
API clients must support:
- Secure token storage
- Scopes
- Rate limits
- Revocation
- Access restrictions
- Request logs
- Idempotency keys where needed
Raw API secrets must never be logged.
12. Indexing and Constraints
Indexes must be designed for:
- Foreign keys
- Unique business codes
- Market and instrument lookup
- Indicator lookup
- Relationship target lookup
- Active relationship queries
- Temporal queries
- Observation timestamps
- Source lookup
- Audit history
Unique constraints must reflect actual business rules and historical validity.
13. Migration Policy
No migrations will be generated until:
1. Conceptual ERD is reviewed.
2. Entity boundaries are approved.
3. Relationship target strategy is approved.
4. Temporal history design is approved.
5. Constraints and indexes are specified.
6. Physical schema is reviewed and approved.
14. Approved Design Decisions

14.1 Market Structure
- Markets are independent top-level entities.
- Submarkets are separate entities; each belongs to exactly one market.
- The markets.parent_id hierarchy is excluded from the MVP.
- Instruments may belong to multiple markets and multiple submarkets.
- Every submarket membership must be consistent with its parent market membership.
- Membership history and validity intervals must be preserved.

14.2 Relationship Versioning
- Relationship revisions are immutable snapshots.
- Valid time and transaction time must be modeled separately.
- Each revision preserves the complete relationship state.
- Historical queries must reconstruct what was valid and what the system knew at a specified time.
- Updating a relationship must never destroy its previous revision.

14.3 Context Conditions
- Conditions support nested AND/OR groups.
- Each condition has a registered field, supported operator, typed value and validation rules.
- Unknown fields, unsupported operators and missing required context must never evaluate as true.
- Invalid conditions cannot be activated.

14.4 Indicator Observations
- Observation values must conform to the indicator's declared data type.
- Supported types include numeric, integer, string, boolean, date, datetime and JSON where justified.
- Original values and revisions must be preserved.
- Observation time and system recording time must be stored separately.

14.5 Market Data
- Market data is independent of indicator observations.
- Each record identifies instrument, source, interval and source timestamp.
- Proposed natural uniqueness: instrument + source + interval + source timestamp.
- OHLC consistency must be enforced.
- Volume must not be negative.
- Corrections must preserve prior versions.

14.6 Sources, Events and News
- Events and news may each be associated with multiple sources.
- Event-source and news-source associations preserve provenance and source-specific timestamps.
- A news item does not by itself prove that an event occurred.

14.7 Audit
- Audit history is append-only.
- Database permissions must restrict modification and deletion of audit records.
- Secrets and credentials must never be written to audit records.
- Polymorphic entity references are an intentional exception where a universal foreign key is impractical.

14.8 MVP Boundaries
- Workflow definitions, workflow runs and notifications are excluded from the initial MVP schema.
- AI proposals and n8n automation remain future capabilities.
- Future integration points may be documented without creating unapproved tables.

14.9 Runtime Compatibility
- Production PHP is fixed at version 8.4.
- All dependencies and application code must be compatible with PHP 8.4.
- Local testing on PHP 8.5 does not replace compatibility testing on PHP 8.4.

15. Remaining Decisions Before Physical Schema Approval

1. Exact physical representation of bitemporal relationship revisions.
2. Exact nested condition-expression schema.
3. Typed observation-value storage strategy.
4. Supported market-data intervals and decimal precision.
5. Uniqueness and overlap rules for historical associations.
6. Physical enforcement of instrument/submarket/market consistency.
7. API token hashing, scopes and revocation schema.
8. Audit immutability and database permission strategy.
9. Final index definitions and query patterns.
