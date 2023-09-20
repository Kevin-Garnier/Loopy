SELECT * FROM users U, notifications N
            WHERE 
            IF(1=N.id_user,N.id_oUser=U.id,NULL)
            ORDER BY date DESC;