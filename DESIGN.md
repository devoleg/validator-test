Created component for validation include `ValidatorInterface` to provide contract for possible future implementations of validators. And `ValidationRuleInterface`  for another purposes and any type of rules.

Implemented singleton `ValidationRulesFactory` allows register all required rules and provide access from an point in system.

`ValidationResult` provides unified validation result to provide predictable response for any type of handler.