<?php
return [
    'required' => 'Поле :attribute обязательно для заполнения.',
    'email' => 'Поле :attribute должно содержать корректный адрес электронной почты.',
    'string' => 'Поле :attribute должно быть строкой.',
    'integer' => 'Поле :attribute должно быть целым числом.',
    'numeric' => 'Поле :attribute должно быть числом.',
    'boolean' => 'Поле :attribute должно иметь значение true или false.',
    'date' => 'Поле :attribute должно содержать корректную дату.',
    'unique' => 'Значение поля :attribute уже используется.',
    'exists' => 'Выбранное значение поля :attribute недействительно.',
    'confirmed' => 'Подтверждение поля :attribute не совпадает.',
    'min' => ['numeric' => 'Поле :attribute должно быть не меньше :min.', 'file' => 'Размер файла :attribute должен быть не меньше :min КБ.', 'string' => 'Поле :attribute должно содержать не менее :min символов.', 'array' => 'Поле :attribute должно содержать не менее :min элементов.'],
    'max' => ['numeric' => 'Поле :attribute не должно превышать :max.', 'file' => 'Размер файла :attribute не должен превышать :max КБ.', 'string' => 'Поле :attribute не должно содержать более :max символов.', 'array' => 'Поле :attribute не должно содержать более :max элементов.'],
    'attributes' => ['name' => 'имя', 'email' => 'электронная почта', 'phone' => 'телефон', 'password' => 'пароль', 'password_confirmation' => 'подтверждение пароля', 'appointment_date' => 'дата приёма', 'start_time' => 'время начала', 'clinic_id' => 'клиника', 'doctor_profile_id' => 'врач', 'patient_phone' => 'телефон пациента', 'rating' => 'оценка', 'comment' => 'комментарий'],
];
