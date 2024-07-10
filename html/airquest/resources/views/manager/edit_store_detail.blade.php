@extends('layouts.layout')
<style>
   

    


    @keyframes processing {
        from {
            width: 0%;
        }

        to {
            width: 100%;
        }
    }

    @keyframes tick {
        0% {
            transform: scale(0.1);
        }

        75% {
            transform: scale(1.2);
        }

        100% {
            transform: scale(1);
        }
    }

   

    .tap-text {
        padding: 1%;
        margin-left: 1%;
        font-size: larger;
    }

    .tap-points {
        padding: 1%;
        margin-left: 1%;
        display: flex;
        gap: 2rem;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

   

    .edit-store {
        width: 80%;
        margin: auto;
        margin-top: 8%;
        border-radius: 10px;
        border: black solid 2px;
        padding: 3%;
        text-align: center;
        height: 70%;

    }

    #save-btn {
        margin: auto;
        margin-top: 10%;
        align-items: center;
        text-align: center;
        display: flex;
        justify-content: center;
    }

    .tap-text {
        padding: 7%;
        margin-top: 0.5rem;
        text-align: left;
        font-size: larger;
    }

    .tap-points {
        padding: 7%;
        margin-left: 0;
        font-size: larger;
        display: flex;
        flex-direction: row;
        gap: 23%;
        align-items: center;
        justify-content: left;
        text-align: center;
    }

    .tap-points p {
        margin: 0.5rem 0;
    }

    .tap-points button {
        background-color: #020202;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s, transform 0.3s;
        margin-top: 0.2rem;
        font-family: 'Kanit', sans-serif;

    }

    .tap-points button:hover {
        border: black solid 1px;
        background-color: whitesmoke;
        color: black;
        transform: scale(1.05);
    }

    .tap-result {
        border: gainsboro solid 1px;
        width: 80%;
        margin: auto;
        height: 6%;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 10px;
    }

    .tap-lock-result {
        width: 22%;

        height: 10%;
        border-radius: 10px;
        border: gainsboro solid 1px;
        margin-top: 1.5rem;
    }

    .tap-lock-result i {
        font-size: 2rem;
    }

    .tap-result input {
        border: none;
        outline: none;
        margin-top: 0;
        width: 85%;
        padding: 0.5rem;
        box-sizing: border-box;
        background: transparent;

    }

    .edit-icon {
        cursor: pointer;
    }

    .tap-result p {
        padding-left: 0.7rem;
    }

    .tap-his-result {
        border: gainsboro solid 1px;
        width: 80%;
        margin: auto;
        height: 6%;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 5%;
        text-align: center;
        background-color: black;
        font-family: 'Kanit', sans-serif;
        font-size: medium;
        gap: 1rem;
        color: white;

    }

    .tap-his-result i {
        padding-left: 0.1rem;
        color: white;

    }

    .btn-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 30%;
    }

    @media only screen and (max-width: 767px) {
        .edit-store {
            width: 80%;
            margin: auto;
            margin-top: 8%;
            border-radius: 10px;
            border: black solid 2px;
            padding: 3%;
            text-align: center;
            height: 70%;

        }

        #save-btn {
            margin: auto;
            margin-top: 10%;
            align-items: center;
            text-align: center;
            display: flex;
            justify-content: center;
        }

        .tap-text {
            padding: 7%;
            margin-top: 0.5rem;
            text-align: left;
            font-size: larger;
        }

        .tap-points {
            padding: 7%;
            margin-left: 0;
            font-size: larger;
            display: flex;
            flex-direction: row;
            gap: 23%;
            align-items: center;
            justify-content: left;
            text-align: center;
        }

        .tap-points p {
            margin: 0.5rem 0;
        }

        .tap-points button {
            background-color: #020202;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s, transform 0.3s;
            margin-top: 0.2rem;
            font-family: 'Kanit', sans-serif;

        }

        .tap-points button:hover {
            border: black solid 1px;
            background-color: whitesmoke;
            color: black;
            transform: scale(1.05);
        }

        .tap-result {
            border: gainsboro solid 1px;
            width: 80%;
            margin: auto;
            height: 6%;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 10px;
        }

        .tap-lock-result {
            width: 22%;

            height: 10%;
            border-radius: 10px;
            border: gainsboro solid 1px;
            margin-top: 1.5rem;
        }

        .tap-lock-result i {
            font-size: 2rem;
        }

        .tap-result input {
            border: none;
            outline: none;
            margin-top: 0;
            width: 85%;
            padding: 0.5rem;
            box-sizing: border-box;
            background: transparent;

        }

        .edit-icon {
            cursor: pointer;
        }

        .tap-result p {
            padding-left: 0.7rem;
        }

        .tap-his-result {
            border: gainsboro solid 1px;
            width: 80%;
            margin: auto;
            height: 6%;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5%;
            text-align: center;
            background-color: black;
            font-family: 'Kanit', sans-serif;
            font-size: medium;
            gap: 1rem;
            color: white;

        }

        .tap-his-result i {
            padding-left: 0.1rem;
            color: white;

        }

        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20%;
        }
    }
</style>
@section('content')
<div>
    <div>
        <form action="{{route('store.update',['id' => $store->u_id])}}" method="POST">
            @csrf
            @method('PUT')
            <div class="edit-store">
                <div class="tap-text">

                    <p><b>ชื่อร้านค้า</b></p>
                </div>
                <div class="tap-result">
                    <input type="text" id="name" name="name" value="{{ $store->u_name }}" readonly>
                    <i class="fas fa-pencil-alt edit-icon" onclick="editField('name')"></i>
                </div>
                <div class="">
                    <div class="tap-text">
                        <p><b>Username</b></p>
                    </div>
                    <div class="tap-result">
                        <p>{{ $store->u_username }}</p>
                    </div>
                </div>
                <div class="">
                    <div class="tap-text">
                        <p><b>Password</b></p>
                    </div>
                    <div class="tap-result">
                        <input type="password" id="password1" name="password" placeholder="••••••••" value="" readonly>
                        <i class="fas fa-pencil-alt edit-icon" onclick="editField('password1')"></i>
                    </div>
                </div>
                <div class="">
                    <div class="tap-points">
                        <p><b>คะแนน</b></p>
                        <div class="">
                            <p>{{ $store->u_points}}</p>
                        </div>

                        <button type="button" onclick="window.location.href = '{{ route('reset.point', $store->u_id) }}';">รีเซ็ต</button>
                    </div>
                    <div>
                        <button type="button" onclick="window.location.href = '{{ route('store.history', $store->u_id) }}';" class="tap-his-result">
                            <i class="fa-solid fa-clock-rotate-left"></i> ดูประวัติการแลกคะแนน
                        </button>

                    </div>
                    <div class="">
                        <button class="tap-lock-result" type="button" onclick="toggleLock('{{ $store->u_id }}')" name="lock">
                            @if($store->u_status == 0)
                            <i class="fa-solid fa-lock"></i>
                            @else
                            <i class="fa-solid fa-lock-open"></i>
                            @endif
                        </button>
                    </div>

                </div>

            </div>
            <div class="btn-submit">
                <button id="btn" class="submit">
                    <p>บันทึก</p>
                </button>


            </div>
        </form>
    </div>
</div>



<script>
    let btn = document.getElementById('btn');
    btn.addEventListener("click", function() {
        btn.setAttribute('class', 'submit process');
        btn.innerHTML = 'กำลังบันทึก';
        setTimeout(() => {
            btn.setAttribute('class', 'submit submitted');
            btn.innerHTML = `
     <span class="tick">&#10004;</span>
     บันทึกสำเร็จ
     `;
        }, 5000);
    });

    function editField(fieldId) {
        var field = document.getElementById(fieldId);
        field.removeAttribute('readonly');
        field.focus();
    }

    function toggleLock(storeId) {
        fetch(`/store/toggle-lock/${storeId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Error toggling lock status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred');
            });
    }
</script>

@endsection