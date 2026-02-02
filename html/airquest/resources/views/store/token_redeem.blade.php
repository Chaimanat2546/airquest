@extends('layouts.layout')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap');

    body {
        font-family: 'Sarabun', sans-serif;
    }
    .frame-token {
        min-height: 100vh;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 20px;
        background-color: #f0f2f5;
    }
    .content-token {
        width: 100%;
        max-width: 500px;
        border-radius: 15px;
        background: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
        padding: 30px;
        text-align: center;
    }
    .token-header {
        font-size: 28px;
        color: #333;
        margin-bottom: 20px;
        font-weight: bold;
    }
    .token-container {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }
    .token-value {
        font-size: 20px;
        background-color: #e9ecef;
        padding: 15px;
        border-radius: 8px 0 0 8px;
        word-break: break-all;
        flex-grow: 1;
        text-align: left;
    }
    .copy-icon {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 15px;
        border-radius: 0 8px 8px 0;
        cursor: pointer;
        transition: background-color 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .copy-icon:hover {
        background-color: #0056b3;
    }
    .token-info {
        font-size: 16px;
        color: #666;
        line-height: 1.6;
    }
    .back-button {
        padding: 15px 30px;
        border: 2px solid #2c2c2c;
        background-color: #1a1a1a;
        color: #ffffff;
        font-size: 1.2rem;
        cursor: pointer;
        border-radius: 30px;
        transition: all 0.4s ease;
        outline: none;
        position: relative;
        overflow: hidden;
        font-weight: bold;
        width: 100%;
        max-width: 500px;
        margin-top: 20px;
    }
    .back-button::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(
            circle,
            rgba(255, 255, 255, 0.25) 0%,
            rgba(255, 255, 255, 0) 70%
        );
        transform: scale(0);
        transition: transform 0.5s ease;
    }
    .back-button:hover::after {
        transform: scale(4);
    }
    .back-button:hover {
        border-color: #666666;
        background: #292929;
    }
    @media (max-width: 768px) {
        .content-token {
            padding: 25px;
        }
        .token-header {
            font-size: 24px;
        }
        .token-value {
            font-size: 18px;
            padding: 12px;
        }
        .copy-icon {
            padding: 12px;
        }
        .token-info {
            font-size: 14px;
        }
    }
</style>

@section('content')
<div class="frame-token">
    <div class="content-token">
        <h1 class="token-header">โทเค็นของคุณ</h1>
        <div class="token-container">
            <div class="token-value" id="tokenValue">{{ $store_token }}</div>
            <button class="copy-icon" onclick="copyToken()" aria-label="คัดลอกโทเค็น">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                </svg>
            </button>
        </div>
        <p class="token-info">กรุณาเก็บรักษาไว้อย่างปลอดภัยและไม่ควรเปิดเผยให้ผู้อื่นทราบ ยกเว้นเจ้าหน้าที่</p>
    </div>
    <button class="back-button" onclick="window.location.href='/store'">Back</button>
</div>

<script>
function copyToken() {
    var tokenText = document.getElementById('tokenValue').innerText;
    navigator.clipboard.writeText(tokenText);
}
</script>
@endsection
