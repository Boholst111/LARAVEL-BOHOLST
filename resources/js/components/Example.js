import React from 'react';
import ReactDOM from 'react-dom';
import { Link } from 'react-router-dom';



import { useEffect, useState } from 'react';

function Example() {
    const [students, setStudents] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetch('/api/students')
            .then(res => res.json())
            .then(data => {
                setStudents(data);
                setLoading(false);
            });
    }, []);

    return (
        <div className="container">
            <div className="row justify-content-center">
                <div className="col-md-8">
                    <div className="card">
                        <div className="card-header">Student List</div>
                        <div className="card-body">
                            {loading ? (
                                <div>Loading...</div>
                            ) : (
                                <ul>
                                    {students.map(student => (
                                        <li key={student.id}>{student.first_name} {student.last_name} (ID: {student.student_id})</li>
                                    ))}
                                </ul>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default Example;




