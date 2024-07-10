@extends('layouts.layout')
<style>
    .frame-reset {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .frame-reset::-webkit-scrollbar {
        display: none;
    }

    .page-reset-point {
        margin-top: 70%;
    }

    .btn-reset {
        margin-top: 15px;
        width: 100%;
        height: 50px;
        border-radius: 7px;
        background-color: black;
        color: white;
        font-size: 16px;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-submit:hover {
        background-color: white;
        border: black solid 1px;
        color: black;
    }

    .page-reset-point p {
        margin-bottom: 10px;
        font-size: 18px;
        text-align: center;
    }

    .token-input-container {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .token-input {
        width: 40px;
        height: 50px;
        text-align: center;
        font-size: 24px;
        border: 2px solid #ccc;
        border-radius: 5px;
        background-color: white;
        transition: border-color 0.3s, background-color 0.3s;
    }

    .token-input:focus {
        border-color: #007bff;
        background-color: #e9f5ff;
        outline: none;
    }

    @media only screen and (max-width: 767px) {
        .frame-reset {
            height: 90%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .page-reset-point {
            margin-top: 0;
        }

        .btn-reset {
            margin-top: 1rem;
            width: 100%;
            height: 50px;
            border-radius: 7px;
            background-color: black;
            color: white;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: white;
            border: black solid 1px;
            color: black;
        }

        .page-reset-point p {
            margin-bottom: 1rem;
            font-size: 18px;
            text-align: center;
        }

        .token-input-container {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .token-input {
            width: 40px;
            height: 50px;
            text-align: center;
            font-size: 24px;
            border: 2px solid #ccc;
            border-radius: 5px;
            background-color: white;
            transition: border-color 0.3s, background-color 0.3s;
        }

        .token-input:focus {
            border-color: #007bff;
            background-color: #e9f5ff;
            outline: none;
        }
    }

    @media only screen and (max-height: 668px) {
        .frame-reset {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .frame-reset::-webkit-scrollbar {
            display: none;
        }

        .page-reset-point {
            margin-top: -10%;
        }

        .btn-reset {
            margin-top: 15px;
            width: 100%;
            height: 50px;
            border-radius: 7px;
            background-color: black;
            color: white;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: white;
            border: black solid 1px;
            color: black;
        }

        .page-reset-point p {
            margin-bottom: 10px;
            font-size: 18px;
            text-align: center;
        }

        .token-input-container {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .token-input {
            width: 40px;
            height: 50px;
            text-align: center;
            font-size: 24px;
            border: 2px solid #ccc;
            border-radius: 5px;
            background-color: white;
            transition: border-color 0.3s, background-color 0.3s;
        }

        .token-input:focus {
            border-color: #007bff;
            background-color: #e9f5ff;
            outline: none;
        }

    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        const inputs = document.querySelectorAll('.token-input');

        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length > 0 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && input.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    });
</script>

@section('content')
<div class="frame-reset">
    <form action="{{ route('reset', ['id' => $user->u_id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="page-reset-point">
            <p>กรุณากรอกรหัสสำหรับรีเซ็ตคะแนน</p>
            <div class="token-input-container">
                <input type="text" name="token[]" maxlength="1" class="token-input" required>
                <input type="text" name="token[]" maxlength="1" class="token-input" required>
                <input type="text" name="token[]" maxlength="1" class="token-input" required>
                <input type="text" name="token[]" maxlength="1" class="token-input" required>
                <input type="text" name="token[]" maxlength="1" class="token-input" required>
                <input type="text" name="token[]" maxlength="1" class="token-input" required>
            </div>
        </div>
        <button class="btn-reset" type="submit">
            <p>
                รีเซ็ตคะแนน
            </p>
        </button>
    </form>
</div>
@endsection