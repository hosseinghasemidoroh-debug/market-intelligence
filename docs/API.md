# REST API Specification

## 1. General
- Base path: /api/v1/
- Architecture: REST
- Data format: JSON
- Character encoding: UTF-8
- Authentication: Dedicated API Client tokens
- Public registration: Disabled

## 2. API Modules

- Authentication
- Dashboard
- Markets
- Submarkets
- Instruments
- Indicators
- Indicator Categories
- Indicator Relationships
- Relationship Resolution
- Observations
- Market Data
- Sources
- Events
- News
- Workflow
- AI Proposals
- Notifications
- Audit Logs

## 3. API Security

Every protected endpoint must enforce:
- Authentication
- Scope authorization
- Resource-level authorization
- Input validation
- Rate limiting
- Request logging

API secrets must never be stored or logged in plaintext.

## 4. API Client

Each client must support:
- Unique identifier
- Hashed token
- Name
- Scopes
- Status
- Expiration
- Revocation
- Last-used timestamp

## 5. Response Structure

Successful response:

{
  "success": true,
  "data": {},
  "meta": {}
}

Error response:

{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Request validation failed",
    "details": {}
  }
}

## 6. HTTP Status Codes

- 200: Success
- 201: Created
- 204: No Content
- 400: Bad Request
- 401: Unauthenticated
- 403: Forbidden
- 404: Not Found
- 409: Conflict
- 422: Validation Error
- 429: Too Many Requests
- 500: Internal Server Error

## 7. API Versioning

Breaking changes require a new API version.

Existing API versions must not change behavior unexpectedly.

## 8. Idempotency

Idempotency keys must be supported for operations where retries could create duplicate records.

## 9. API Documentation

Endpoint specifications must document:
- HTTP method
- URL
- Authentication
- Required scopes
- Parameters
- Request schema
- Response schema
- Validation rules
- Error responses
