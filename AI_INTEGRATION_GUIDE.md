# AI Integration Guide for Bossman Edits

## Overview
This document outlines the AI integration points and implementation strategy for the Bossman Edits platform using OpenRouter API for accessing various AI models.

## AI Integration Points

### 1. AI Playlist Generation
**Location**: Main site AI playlist feature (`ai-playlist.php`)
**Purpose**: Generate personalized playlists based on user prompts
**Implementation**: 
- User submits natural language prompt (e.g., "Create a workout playlist with high-energy Afrobeat")
- System sends prompt to AI model via OpenRouter API
- AI returns structured playlist with song recommendations
- System matches recommendations with available songs in database

**Database Tables Used**:
- `ai_playlists` - Store generated playlists and user feedback
- `songs` - Match AI recommendations with available tracks
- `ai_training_data` - Store user interactions for model improvement

**API Endpoint**: `/api/ai/generate-playlist.php`

### 2. Song Recommendation Engine
**Location**: Main site song browsing and user dashboard
**Purpose**: Recommend songs based on user listening history and preferences
**Implementation**:
- Analyze user download history, genre preferences, and listening patterns
- Use AI to generate personalized recommendations
- Consider factors like BPM, key, genre, and mood

**Database Tables Used**:
- `users` - User preferences and AI settings
- `downloads` - User download history
- `songs` - Available tracks with metadata
- `ai_training_data` - User interaction patterns

**API Endpoint**: `/api/ai/recommendations.php`

### 3. Content Tagging and Categorization
**Location**: Admin panel song management
**Purpose**: Automatically tag songs and suggest categories
**Implementation**:
- Analyze song metadata, title, and artist information
- Generate relevant tags and mood descriptors
- Suggest appropriate categories and genres

**Database Tables Used**:
- `songs` - Store AI-generated tags and analysis
- `ai_training_data` - Store tagging accuracy feedback

**API Endpoint**: `/admin/api/ai/analyze-song.php`

### 4. User Behavior Analytics
**Location**: Admin panel analytics section
**Purpose**: Analyze user behavior patterns and preferences
**Implementation**:
- Process user activity logs and download patterns
- Generate insights about popular genres, peak usage times
- Predict user churn and engagement metrics

**Database Tables Used**:
- `analytics_events` - User interaction events
- `activity_logs` - User activity history
- `ai_training_data` - Behavioral analysis data

**API Endpoint**: `/admin/api/ai/user-analytics.php`

### 5. Smart Search Enhancement
**Location**: Main site search functionality
**Purpose**: Improve search results with semantic understanding
**Implementation**:
- Process natural language search queries
- Understand intent and context (e.g., "sad songs for rainy days")
- Return relevant results beyond exact keyword matches

**Database Tables Used**:
- `songs` - Search through song database
- `ai_training_data` - Store search queries and results

**API Endpoint**: `/api/ai/smart-search.php`

## OpenRouter Integration

### Configuration
```php
// AI Configuration (stored in system_settings table)
$ai_config = [
    'api_key' => 'your_openrouter_api_key',
    'base_url' => 'https://openrouter.ai/api/v1',
    'default_model' => 'anthropic/claude-3-sonnet',
    'max_tokens' => 1000,
    'temperature' => 0.7
];
```

### Recommended Models
1. **Claude 3 Sonnet** (`anthropic/claude-3-sonnet`)
   - Best for playlist generation and content analysis
   - High accuracy and context understanding
   - Good for creative tasks

2. **Claude 3 Haiku** (`anthropic/claude-3-haiku`)
   - Faster responses for real-time features
   - Good for simple tagging and categorization
   - Cost-effective for high-volume requests

3. **GPT-4** (`openai/gpt-4`)
   - Alternative for complex reasoning tasks
   - Good for user behavior analysis

### Sample Implementation

```php
class AIService {
    private $config;
    
    public function __construct($config) {
        $this->config = $config;
    }
    
    public function generatePlaylist($prompt, $userPreferences = []) {
        $messages = [
            [
                'role' => 'system',
                'content' => 'You are a DJ and music expert. Generate playlists based on user requests.'
            ],
            [
                'role' => 'user',
                'content' => $this->buildPlaylistPrompt($prompt, $userPreferences)
            ]
        ];
        
        return $this->callOpenRouter($messages);
    }
    
    private function callOpenRouter($messages) {
        $data = [
            'model' => $this->config['default_model'],
            'messages' => $messages,
            'max_tokens' => $this->config['max_tokens'],
            'temperature' => $this->config['temperature']
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->config['base_url'] . '/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->config['api_key'],
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
}
```

## Database Schema for AI Features

### AI-Specific Tables
The database schema includes several tables designed for AI functionality:

1. **`ai_playlists`** - Store generated playlists and user feedback
2. **`ai_training_data`** - Collect data for model improvement
3. **`analytics_events`** - Track user interactions for AI analysis

### AI-Enhanced Existing Tables
Several existing tables include AI-specific fields:

1. **`songs`** table includes:
   - `ai_generated_tags` (JSON) - AI-generated tags and descriptors
   - `ai_mood_analysis` (JSON) - Mood and energy analysis
   - `ai_similarity_score` (JSON) - Similarity to other songs

2. **`users`** table includes:
   - `ai_preferences` (JSON) - User AI preferences and settings

3. **`marketplace_products`** table includes:
   - `ai_generated_tags` (JSON) - AI-generated product tags
   - `ai_category_suggestions` (JSON) - AI category suggestions

## Implementation Phases

### Phase 1: Basic AI Playlist Generation
- Implement core playlist generation functionality
- Set up OpenRouter API integration
- Create basic admin monitoring tools

### Phase 2: Enhanced Recommendations
- Add personalized song recommendations
- Implement user preference learning
- Add feedback collection system

### Phase 3: Advanced Analytics
- Implement user behavior analysis
- Add predictive analytics
- Create comprehensive AI dashboard

### Phase 4: Smart Features
- Implement semantic search
- Add automatic content tagging
- Create AI-powered content curation

## Security Considerations

1. **API Key Management**
   - Store API keys securely in environment variables
   - Implement key rotation policies
   - Monitor API usage and costs

2. **Rate Limiting**
   - Implement rate limiting for AI requests
   - Cache AI responses when appropriate
   - Set usage quotas per user/session

3. **Data Privacy**
   - Anonymize user data sent to AI models
   - Implement data retention policies
   - Ensure GDPR compliance for AI processing

## Monitoring and Analytics

### AI Performance Metrics
- Response time and accuracy
- User satisfaction with AI-generated content
- API usage and costs
- Model performance comparison

### Admin Dashboard Features
- Real-time AI request monitoring
- User feedback analysis
- Cost tracking and optimization
- Model performance metrics

## Future Enhancements

1. **Voice Integration**
   - Voice-to-text playlist requests
   - Audio analysis for mood detection

2. **Advanced Personalization**
   - Machine learning for user preference modeling
   - Collaborative filtering recommendations

3. **Content Generation**
   - AI-generated song descriptions
   - Automated playlist artwork creation

4. **Multi-language Support**
   - Support for multiple languages in AI interactions
   - Localized music recommendations

## Testing Strategy

1. **Unit Tests**
   - Test AI service integration
   - Validate response parsing
   - Test error handling

2. **Integration Tests**
   - End-to-end playlist generation
   - Database integration testing
   - API rate limiting tests

3. **User Acceptance Testing**
   - Playlist quality evaluation
   - User experience testing
   - Performance benchmarking

## Deployment Checklist

- [ ] OpenRouter API key configured
- [ ] Database schema updated with AI tables
- [ ] AI service classes implemented
- [ ] Admin monitoring tools deployed
- [ ] Rate limiting configured
- [ ] Error handling implemented
- [ ] Logging and monitoring set up
- [ ] User feedback collection enabled
- [ ] Performance metrics tracking active
- [ ] Security measures implemented
