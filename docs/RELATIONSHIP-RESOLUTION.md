# Indicator Relationship Resolution Specification

## 1. Objective

Define deterministic and auditable rules for resolving indicator relationships at three levels:

1. Market
2. Submarket
3. Instrument

## 2. Specificity Hierarchy

The default specificity order is:

Instrument > Submarket > Market

A more specific relationship does not automatically delete or modify its parent relationship.

All valid parent relationships remain preserved.

## 3. Resolution Modes

### 3.1 Inherit

The relationship is inherited from its parent scope unless a more specific applicable rule changes the resolution.

### 3.2 Override

The relationship replaces the inherited result for its explicitly defined scope.

The parent relationship remains unchanged.

### 3.3 Independent

The relationship is evaluated independently and does not automatically inherit the parent's impact.

### 3.4 Combine

Multiple applicable relationships may be combined only through an explicitly configured aggregation strategy.

Implicit addition, averaging, or coefficient multiplication is prohibited.

If no approved aggregation strategy exists, the system must report an unresolved combination.

## 4. Resolution Procedure

For a given indicator, target, timestamp, and context:

1. Retrieve all relevant relationships.
2. Exclude inactive relationships.
3. Validate their effective time intervals.
4. Evaluate contextual conditions.
5. Identify applicable market relationships.
6. Identify applicable submarket relationships.
7. Identify applicable instrument relationships.
8. Apply specificity and resolution modes.
9. Evaluate priority among relationships at the same scope.
10. Detect unresolved conflicts.
11. Produce the resolved result with its complete provenance.

## 5. Priority

Priority is evaluated among relationships with equivalent target specificity.

A higher priority takes precedence only when the relationship resolution mode permits precedence.

Priority must not silently override an explicit conflict or incompatible relationship definition.

## 6. Context Conditions

Conditions must support:

- AND groups
- OR groups
- Comparison operators
- Typed values
- Explicit field definitions

Conditions must be validated before activation.

An unsupported or unknown condition must not be treated as true.

## 7. Conflict Detection

The system must identify:

- Conflicting active relationships
- Equal-priority conflicts
- Overlapping validity periods
- Incompatible direction and coefficient
- Ambiguous combination rules
- Invalid inheritance
- Missing contextual information

Unresolved conflicts must be visible to Super Admin.

The system must never silently select an arbitrary result.

## 8. Resolution Output

Every resolution result must include:

- Indicator
- Requested target
- Evaluation timestamp
- Evaluation context
- Effective coefficient
- Direction
- Strength
- Time horizon
- Applied relationship IDs
- Applied resolution modes
- Inheritance path
- Priority decisions
- Conflict status
- Resolution explanation

## 9. Historical Reproducibility

A historical resolution must use the relationship versions and contextual information effective at the requested evaluation time.

The system must distinguish valid time from system recording time.

## 10. Approval Requirements

No relationship-resolution implementation should begin until:

1. This specification is reviewed.
2. Combination strategies are explicitly defined.
3. Condition expression semantics are approved.
4. Conflict-handling behavior is approved.
5. Historical resolution requirements are approved.


## 11. Approved Condition Expression Model

Context conditions must support nested logical expressions.

Examples of supported logical structures:
- A AND B
- A OR B
- (A AND B) OR (C AND D)

Each leaf condition must define:
- A registered context field.
- A supported comparison operator.
- A value with a compatible data type.

The expression must be validated before activation.
Unknown fields, unsupported operators or missing required context must produce an explicit evaluation error or unresolved result, never an implicit true result.

## 12. Temporal Revision Requirements

Every relationship revision must preserve:
- Valid-from and valid-until timestamps.
- Transaction/recorded-from timestamp.
- Transaction/recorded-until timestamp where applicable.
- Complete relationship state.
- Change reason and responsible actor.

Historical evaluation must distinguish:
1. What relationship was valid at the requested real-world time.
2. What relationship the system knew at the requested historical system time.

A revision must never overwrite or erase a previous revision.

## 13. Combination Strategy Approval

The existence of the Combine mode does not authorize arbitrary mathematical aggregation.

Each combination strategy must be explicitly defined, versioned and approved before use.
Until an approved strategy exists, a combination request must return an unresolved combination status.
