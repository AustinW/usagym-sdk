# Changelog

## 3.2.0

### Changed
- `MemberType::Professional` (`PRO`) and `MemberType::JuniorProfessional` (`JPRO`) are coach types. Every coach list row (`reservations/coach`) carries one of them.
  - `isCoach()` is now true for both. `isJudge()` is now false for both.
  - `isDeprecated()` is now false for both, and `label()` drops "(Deprecated)": "Professional", "Junior Professional".
- `reservations()->coaches()` and `reservations()->clubs()` throw `ApiException` when a 200 answer has no `data.reservations`. Before, they returned `[]`, which a caller that stores the list reads as "everyone left". An empty list (`"reservations": []`) still returns `[]`. `clubs()` still returns `[]` for a 404.
- `UsaGymException::fromResponse()` keeps the HTTP status (and the typed exception, e.g. `AuthenticationException` for 403) when the error body is not JSON, such as a plain-text or HTML refusal. Before, a `JsonException` escaped and the status was lost.
- `VerificationResult::$memberType` is now `?MemberType`. It is null when USAG sends no member type (for example `IneligibleReason` "Wrong Member Type"), an unknown one, or a non-string one. It no longer throws.

### Added
- `MemberType::isJuniorCoach()`: true for `JPRO` only (a coach of 16 or 17). `verification/coach` returns `CCOACH` for junior and adult coaches, so use the coach list row.
- `MemberStatus::NotAMember` (`'Not a member'`): not good standing, cannot participate.
- `MemberType::Unknown` and `MemberStatus::Unknown`. A reservation row (athlete, coach, judge, group) with a missing, unknown or non-string type or status reads as `Unknown` instead of throwing, so one bad row does not stop a list. `MemberStatus::Unknown` is a problem status: not good standing, cannot participate.
- `MemberType::orUnknown()` and `MemberStatus::orUnknown()`: read an API value, `Unknown` when not recognised.
- `memberTypeRaw` / `statusRaw` on the reservation DTOs and `memberTypeRaw` on `VerificationResult`: the raw API value as a string (null when absent). The constructor parameters are optional.
