
# Entity Relationship Diagram
# Trading Market Intelligence System

## 1. Core Domain

```mermaid
erDiagram
    USERS ||--o{ AUDIT_LOGS : performs

    MARKETS ||--o{ SUBMARKETS : contains
    MARKETS ||--o{ INSTRUMENT_MARKETS : includes
    INSTRUMENTS ||--o{ INSTRUMENT_MARKETS : belongs_to
    SUBMARKETS ||--o{ INSTRUMENT_SUBMARKETS : includes
    INSTRUMENTS ||--o{ INSTRUMENT_SUBMARKETS : belongs_to

    INDICATORS ||--o{ INDICATOR_CATEGORY_MAP : categorized
    INDICATOR_CATEGORIES ||--o{ INDICATOR_CATEGORY_MAP : contains

    INDICATORS ||--o{ INDICATOR_RELATIONSHIPS : has
    MARKETS ||--o{ INDICATOR_RELATIONSHIPS : target
    SUBMARKETS ||--o{ INDICATOR_RELATIONSHIPS : target
    INSTRUMENTS ||--o{ INDICATOR_RELATIONSHIPS : target

    INDICATOR_RELATIONSHIPS ||--o{ RELATIONSHIP_VERSIONS : versioned
    INDICATOR_RELATIONSHIPS ||--o{ RELATIONSHIP_CONDITIONS : conditioned

    INDICATORS ||--o{ INDICATOR_OBSERVATIONS : observed
    SOURCES ||--o{ INDICATOR_OBSERVATIONS : sourced

    INSTRUMENTS ||--o{ MARKET_DATA : has
    SOURCES ||--o{ MARKET_DATA : sourced

    SOURCES ||--o{ EVENT_SOURCES : reports
    EVENTS ||--o{ EVENT_SOURCES : has_sources
    SOURCES ||--o{ NEWS_SOURCES : publishes
    NEWS ||--o{ NEWS_SOURCES : has_sources

    USERS ||--o{ EVENTS : creates
    USERS ||--o{ NEWS : creates
    USERS ||--o{ INDICATOR_OBSERVATIONS : creates

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamp created_at
        timestamp updated_at
    }

    MARKETS {
        bigint id PK
        string name
        string code UK
        text description
        string status
        timestamp created_at
        timestamp updated_at
    }

    SUBMARKETS {
        bigint id PK
        bigint market_id FK
        string name
        string code
        string status
        timestamp created_at
        timestamp updated_at
    }

    INSTRUMENTS {
        bigint id PK
        string symbol UK
        string name
        string instrument_type
        string status
        timestamp created_at
        timestamp updated_at
    }

    INSTRUMENT_MARKETS {
        bigint id PK
        bigint instrument_id FK
        bigint market_id FK
        date valid_from
        date valid_until
    }

    INSTRUMENT_SUBMARKETS {
        bigint id PK
        bigint instrument_id FK
        bigint submarket_id FK
        date valid_from
        date valid_until
    }

    INDICATORS {
        bigint id PK
        string name
        string code UK
        text description
        string data_type
        string status
        timestamp created_at
        timestamp updated_at
    }

    INDICATOR_CATEGORIES {
        bigint id PK
        string name
        string code UK
        text description
    }

    INDICATOR_CATEGORY_MAP {
        bigint indicator_id FK
        bigint category_id FK
    }

    INDICATOR_RELATIONSHIPS {
        bigint id PK
        bigint indicator_id FK
        bigint market_id FK
        bigint submarket_id FK
        bigint instrument_id FK
        decimal coefficient
        string direction
        string strength
        string time_horizon
        string resolution_mode
        integer priority
        string status
        datetime valid_from
        datetime valid_until
        bigint created_by FK
        timestamp created_at
        timestamp updated_at
    }

    RELATIONSHIP_VERSIONS {
        bigint id PK
        bigint relationship_id FK
        json snapshot
        text change_reason
        bigint changed_by FK
        timestamp created_at
    }

    RELATIONSHIP_CONDITIONS {
        bigint id PK
        bigint relationship_id FK
        string field
        string operator
        json value
        string condition_group
    }

    INDICATOR_OBSERVATIONS {
        bigint id PK
        bigint indicator_id FK
        bigint source_id FK
        decimal numeric_value
        text text_value
        datetime observed_at
        datetime recorded_at
        string status
        bigint created_by FK
        timestamp created_at
    }

    MARKET_DATA {
        bigint id PK
        bigint instrument_id FK
        bigint source_id FK
        decimal open
        decimal high
        decimal low
        decimal close
        decimal volume
        datetime recorded_at
        datetime source_timestamp
    }

    SOURCES {
        bigint id PK
        string name
        string source_type
        string url
        string status
        text description
        timestamp created_at
    }

    EVENTS {
        bigint id PK
        bigint source_id FK
        string title
        text description
        string event_type
        datetime occurred_at
        string status
        bigint created_by FK
        timestamp created_at
    }

    NEWS {
        bigint id PK
        bigint source_id FK
        string title
        text content
        string url
        datetime published_at
        string language
        string status
        bigint created_by FK
        timestamp created_at
    }

    EVENT_SOURCES {
        bigint event_id PK, FK
        bigint source_id PK, FK
        datetime reported_at
        string source_reference
        text notes
        timestamp created_at
    }

    NEWS_SOURCES {
        bigint news_id PK, FK
        bigint source_id PK, FK
        datetime retrieved_at
        string source_reference
        timestamp created_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string entity_type
        bigint entity_id
        json old_values
        json new_values
        string ip_address
        timestamp created_at
    }
