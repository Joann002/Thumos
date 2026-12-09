# Thumos API Documentation

## Authentication

All API endpoints require authentication using Laravel Sanctum.

```bash
Authorization: Bearer {token}
```

## Endpoints

### Goals

#### GET /api/goals
Get all goals for the authenticated user.

**Query Parameters:**
- `status` (optional): Filter by status (active, completed)

**Response:**
```json
{
  "goals": [
    {
      "id": 1,
      "title": "Learn Spanish",
      "status": "active",
      "progress_percentage": 45
    }
  ]
}
```

#### GET /api/goals/{id}
Get a specific goal with tasks.

### Habits

#### GET /api/habits
Get all habits for the authenticated user.

#### GET /api/habits/{id}
Get a specific habit with logs.

#### GET /api/habits/{id}/statistics
Get habit statistics (streak, completion rate).

### Journal

#### GET /api/journal
Get all journal entries (paginated).

#### GET /api/journal/{id}
Get a specific journal entry.

### Statistics

#### GET /api/statistics
Get user statistics for a date range.

**Query Parameters:**
- `period` (optional): Number of days (default: 30)

**Response:**
```json
{
  "habits": {
    "total_habits": 5,
    "total_completions": 120,
    "average_streak": 8
  },
  "goals": {
    "total_goals": 3,
    "completed_goals": 1,
    "completion_rate": 33.33
  },
  "journal": {
    "total_entries": 25,
    "average_mood": 4.2
  }
}
```
