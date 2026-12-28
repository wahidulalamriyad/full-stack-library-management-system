<?php
/* =====================================================================
   user_form.php  -  Reading the user form
   ---------------------------------------------------------------------
   Two pages have (almost) the same form: Register and the admin's
   Manage Users. Both read it with the functions in this file.
   ===================================================================== */

// An empty form for a new user
function emptyUser(): array
{
    return [
        "full_name" => "", "username" => "", "email" => "", "phone" => "",
        "gender" => "", "date_of_birth" => "", "role" => "", "status" => "Active",
    ];
}

// Every detail field of every type. A student leaves the librarian and
// visitor fields empty, and only the fields of the chosen role are checked.
function emptyDetails(): array
{
    return [
        "student_id" => "", "department" => "", "semester" => "", "favourite_subjects" => "",
        "employee_id" => "", "qualification" => "", "experience_years" => "", "shift" => "",
        "nid" => "", "occupation" => "", "organization" => "", "address" => "", "interests" => "",
    ];
}

function readUserForm(): array
{
    return [
        "full_name"     => postValue("full_name"),
        "username"      => postValue("username"),
        "email"         => postValue("email"),
        "phone"         => postValue("phone"),
        "gender"        => postValue("gender"),
        "date_of_birth" => postValue("date_of_birth"),
        "role"          => postValue("role"),
        "status"        => postValue("status"),
    ];
}

function readDetailsForm(): array
{
    return [
        // Student
        "student_id"         => postValue("student_id"),
        "department"         => postValue("department"),
        "semester"           => postValue("semester"),
        "favourite_subjects" => postCheckboxes("favourite_subjects", FAVOURITE_SUBJECTS),
        // Librarian
        "employee_id"        => strtoupper(postValue("employee_id")),
        "qualification"      => postValue("qualification"),
        "experience_years"   => postValue("experience_years"),
        "shift"              => postValue("shift"),
        // Visitor
        "nid"                => postValue("nid"),
        "occupation"         => postValue("occupation"),
        "organization"       => postValue("organization"),
        "address"            => postValue("address"),
        "interests"          => postCheckboxes("interests", INTERESTS),
    ];
}
