<?php
/**
 * AI API 配置
 * 
 * 获取 DeepSeek API Key：
 * 1. 访问 https://platform.deepseek.com/ 注册账号
 * 2. 进入 API Keys 页面创建新的 Key
 * 3. 将 Key 填入下方 DEEPSEEK_API_KEY
 */

define('DEEPSEEK_API_KEY', '');
define('DEEPSEEK_API_URL', 'https://api.deepseek.com/chat/completions');
define('DEEPSEEK_MODEL', 'deepseek-v4-flash');
define('DEEPSEEK_MAX_TOKENS', 2048);
