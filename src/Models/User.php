<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User
{
    public static function findByUsername(
        string $username
    ): ?array {
        $stmt =
            Database::connection()->prepare(
                'SELECT *
                 FROM users
                 WHERE username = :username
                 LIMIT 1'
            );

        $stmt->execute([
            'username' =>
                $username,
        ]);

        $row =
            $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Tìm duy nhất một tài khoản theo email.
     *
     * Email trong schema hiện tại chưa có UNIQUE constraint.
     * Nếu có nhiều tài khoản cùng email, trả về null để không
     * reset nhầm tài khoản.
     */
    public static function findByEmail(
        string $email
    ): ?array {
        $email =
            trim($email);

        if ($email === '') {
            return null;
        }

        $stmt =
            Database::connection()->prepare(
                'SELECT *
                 FROM users
                 WHERE email = :email
                 LIMIT 2'
            );

        $stmt->execute([
            'email' =>
                $email,
        ]);

        $rows =
            $stmt->fetchAll();

        if (count($rows) !== 1) {
            return null;
        }

        return $rows[0];
    }

    public static function find(
        int $id
    ): ?array {
        $stmt =
            Database::connection()->prepare(
                'SELECT *
                 FROM users
                 WHERE id = :id
                 LIMIT 1'
            );

        $stmt->execute([
            'id' =>
                $id,
        ]);

        $row =
            $stmt->fetch();

        return $row ?: null;
    }

    public static function all(): array
    {
        return Database::connection()
            ->query(
                'SELECT
                    id,
                    username,
                    full_name,
                    email,
                    phone,
                    role,
                    status,
                    created_at
                 FROM users
                 ORDER BY id ASC'
            )
            ->fetchAll();
    }

    public static function create(
        array $data
    ): int {
        $stmt =
            Database::connection()->prepare(
                'INSERT INTO users (
                    username,
                    password_hash,
                    full_name,
                    email,
                    phone,
                    role,
                    status
                ) VALUES (
                    :username,
                    :password_hash,
                    :full_name,
                    :email,
                    :phone,
                    :role,
                    :status
                )'
            );

        $stmt->execute([
            'username' =>
                $data['username'],

            'password_hash' =>
                password_hash(
                    $data['password'],
                    PASSWORD_BCRYPT
                ),

            'full_name' =>
                $data['full_name'],

            'email' =>
                $data['email']
                ?? null,

            'phone' =>
                $data['phone']
                ?? null,

            'role' =>
                $data['role'],

            'status' =>
                $data['status']
                ?? 'active',
        ]);

        return (int)
            Database::connection()
                ->lastInsertId();
    }

    public static function update(
        int $id,
        array $data
    ): bool {
        $fields = [];

        $params = [
            'id' =>
                $id,
        ];

        foreach (
            [
                'full_name',
                'email',
                'phone',
                'role',
                'status',
            ]
            as $column
        ) {
            if (
                !array_key_exists(
                    $column,
                    $data
                )
            ) {
                continue;
            }

            $fields[] =
                "{$column} = :{$column}";

            $params[$column] =
                $data[$column];
        }

        if (
            array_key_exists(
                'password',
                $data
            )
            && $data['password'] !== null
            && $data['password'] !== ''
        ) {
            $fields[] =
                'password_hash = :password_hash';

            $params['password_hash'] =
                password_hash(
                    $data['password'],
                    PASSWORD_BCRYPT
                );
        }

        if (empty($fields)) {
            return false;
        }

        $sql =
            'UPDATE users SET '
            . implode(
                ', ',
                $fields
            )
            . ' WHERE id = :id';

        $stmt =
            Database::connection()->prepare(
                $sql
            );

        return $stmt->execute(
            $params
        );
    }

    /**
     * Đổi trực tiếp password của tài khoản.
     */
    public static function updatePassword(
        int $id,
        string $password
    ): bool {
        if (
            $id <= 0
            || $password === ''
        ) {
            return false;
        }

        $stmt =
            Database::connection()->prepare(
                'UPDATE users
                 SET password_hash = :password_hash
                 WHERE id = :id'
            );

        return $stmt->execute([
            'password_hash' =>
                password_hash(
                    $password,
                    PASSWORD_BCRYPT
                ),

            'id' =>
                $id,
        ]);
    }

    /**
     * =========================================================
     * PASSWORD RESET - OTP
     * =========================================================
     *
     * Tạo OTP 6 số để gửi về email.
     *
     * Database chỉ lưu SHA-256 của OTP.
     * OTP raw chỉ được trả về cho lớp gọi để gửi email.
     *
     * @return array{
     *     reset_id:int,
     *     otp:string,
     *     expires_at:string
     * }
     */
    public static function createPasswordResetOtp(
        int $userId,
        int $ttlMinutes = 5
    ): array {
        if ($userId <= 0) {
            throw new \RuntimeException(
                'Tài khoản không hợp lệ.'
            );
        }

        $ttlMinutes =
            max(
                1,
                min(
                    30,
                    $ttlMinutes
                )
            );

        $pdo =
            Database::connection();

        /*
         * Vô hiệu hóa toàn bộ OTP cũ chưa dùng
         * của tài khoản này.
         */
        $invalidateStmt =
            $pdo->prepare(
                'UPDATE password_resets
                 SET used_at = NOW()
                 WHERE user_id = :user_id
                   AND used_at IS NULL'
            );

        $invalidateStmt->execute([
            'user_id' =>
                $userId,
        ]);

        /*
         * OTP gồm đúng 6 chữ số.
         *
         * Dùng random_int() thay vì rand() để có
         * nguồn ngẫu nhiên an toàn hơn.
         */
        $otp =
            str_pad(
                (string) random_int(
                    0,
                    999999
                ),
                6,
                '0',
                STR_PAD_LEFT
            );

        /*
         * Database chỉ lưu hash của OTP.
         */
        $otpHash =
            hash(
                'sha256',
                $otp
            );

        $expiresAt =
            date(
                'Y-m-d H:i:s',
                time()
                + (
                    $ttlMinutes
                    * 60
                )
            );

        $stmt =
            $pdo->prepare(
                'INSERT INTO password_resets (
                    user_id,
                    token_hash,
                    expires_at
                ) VALUES (
                    :user_id,
                    :token_hash,
                    :expires_at
                )'
            );

        $stmt->execute([
            'user_id' =>
                $userId,

            'token_hash' =>
                $otpHash,

            'expires_at' =>
                $expiresAt,
        ]);

        return [
            'reset_id' =>
                (int) $pdo->lastInsertId(),

            'otp' =>
                $otp,

            'expires_at' =>
                $expiresAt,
        ];
    }

    /**
     * Tìm OTP reset còn hiệu lực theo reset_id.
     *
     * Hàm này CHỈ lấy bản ghi reset đang còn hiệu lực.
     * OTP được kiểm tra riêng bằng hash_equals().
     */
    public static function findValidPasswordResetOtp(
        int $resetId
    ): ?array {
        if ($resetId <= 0) {
            return null;
        }

        $stmt =
            Database::connection()->prepare(
                'SELECT
                    pr.id AS reset_id,
                    pr.user_id,
                    pr.token_hash,
                    pr.expires_at,
                    pr.used_at,

                    u.username,
                    u.full_name,
                    u.email,
                    u.phone,
                    u.role,
                    u.status

                 FROM password_resets pr

                 INNER JOIN users u
                    ON u.id = pr.user_id

                 WHERE pr.id = :reset_id
                   AND pr.used_at IS NULL
                   AND pr.expires_at > NOW()

                 LIMIT 1'
            );

        $stmt->execute([
            'reset_id' =>
                $resetId,
        ]);

        $row =
            $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Kiểm tra OTP người dùng nhập.
     *
     * Không consume OTP tại đây.
     * Sau khi xác thực thành công, AuthController sẽ lưu trạng thái
     * verified trong session. Khi đổi mật khẩu hoàn tất mới consume OTP.
     */
    public static function verifyPasswordResetOtp(
        int $resetId,
        string $otp
    ): ?array {
        $otp =
            trim($otp);

        if (
            $resetId <= 0
            || !preg_match(
                '/^\d{6}$/',
                $otp
            )
        ) {
            return null;
        }

        $reset =
            self::findValidPasswordResetOtp(
                $resetId
            );

        if ($reset === null) {
            return null;
        }

        $otpHash =
            hash(
                'sha256',
                $otp
            );

        if (
            !hash_equals(
                (string) $reset['token_hash'],
                $otpHash
            )
        ) {
            return null;
        }

        return $reset;
    }

    /**
     * Tìm reset record theo ID, miễn là record vẫn còn hiệu lực.
     *
     * Dùng ở bước cuối khi đổi mật khẩu sau khi OTP đã được
     * xác thực trong session.
     */
    public static function findValidPasswordResetById(
        int $resetId
    ): ?array {
        return self::findValidPasswordResetOtp(
            $resetId
        );
    }

    /**
     * =========================================================
     * PASSWORD RESET - OLD TOKEN FLOW
     * =========================================================
     *
     * Giữ lại các hàm token cũ trong giai đoạn chuyển đổi
     * để tránh làm hỏng AuthController hiện tại.
     */

    /**
     * Tạo token reset mật khẩu.
     *
     * Token trả về cho ứng dụng/email là token thô.
     * Database chỉ lưu SHA-256 của token.
     *
     * @return array{
     *     token:string,
     *     expires_at:string
     * }
     */
    public static function createPasswordResetToken(
        int $userId,
        int $ttlMinutes = 30
    ): array {
        if ($userId <= 0) {
            throw new \RuntimeException(
                'Tài khoản không hợp lệ.'
            );
        }

        $ttlMinutes =
            max(
                5,
                min(
                    120,
                    $ttlMinutes
                )
            );

        $pdo =
            Database::connection();

        /*
         * Vô hiệu hóa toàn bộ token cũ chưa dùng
         * của tài khoản này.
         */
        $invalidateStmt =
            $pdo->prepare(
                'UPDATE password_resets
                 SET used_at = NOW()
                 WHERE user_id = :user_id
                   AND used_at IS NULL'
            );

        $invalidateStmt->execute([
            'user_id' =>
                $userId,
        ]);

        /*
         * Token raw 32 byte = 256 bit entropy.
         */
        $token =
            bin2hex(
                random_bytes(32)
            );

        $tokenHash =
            hash(
                'sha256',
                $token
            );

        $expiresAt =
            date(
                'Y-m-d H:i:s',
                time()
                + (
                    $ttlMinutes
                    * 60
                )
            );

        $stmt =
            $pdo->prepare(
                'INSERT INTO password_resets (
                    user_id,
                    token_hash,
                    expires_at
                ) VALUES (
                    :user_id,
                    :token_hash,
                    :expires_at
                )'
            );

        $stmt->execute([
            'user_id' =>
                $userId,

            'token_hash' =>
                $tokenHash,

            'expires_at' =>
                $expiresAt,
        ]);

        return [
            'token' =>
                $token,

            'expires_at' =>
                $expiresAt,
        ];
    }

    /**
     * Tìm token reset còn hiệu lực.
     *
     * Chỉ trả về token:
     * - đúng hash
     * - chưa được sử dụng
     * - chưa hết hạn
     */
    public static function findValidPasswordReset(
        string $token
    ): ?array {
        $token =
            trim($token);

        if ($token === '') {
            return null;
        }

        /*
         * Token của chúng ta phải có dạng
         * hex 64 ký tự vì được tạo từ 32 byte.
         */
        if (
            !preg_match(
                '/^[a-f0-9]{64}$/i',
                $token
            )
        ) {
            return null;
        }

        $tokenHash =
            hash(
                'sha256',
                $token
            );

        $stmt =
            Database::connection()->prepare(
                'SELECT
                    pr.id AS reset_id,
                    pr.user_id,
                    pr.token_hash,
                    pr.expires_at,
                    pr.used_at,

                    u.username,
                    u.full_name,
                    u.email,
                    u.phone,
                    u.role,
                    u.status

                 FROM password_resets pr

                 INNER JOIN users u
                    ON u.id = pr.user_id

                 WHERE pr.token_hash = :token_hash
                   AND pr.used_at IS NULL
                   AND pr.expires_at > NOW()

                 LIMIT 1'
            );

        $stmt->execute([
            'token_hash' =>
                $tokenHash,
        ]);

        $row =
            $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Đánh dấu reset record đã sử dụng.
     *
     * Trả về false nếu record đã được sử dụng,
     * hết hạn hoặc không tồn tại.
     */
    public static function consumePasswordResetToken(
        int $resetId
    ): bool {
        if ($resetId <= 0) {
            return false;
        }

        $stmt =
            Database::connection()->prepare(
                'UPDATE password_resets
                 SET used_at = NOW()
                 WHERE id = :id
                   AND used_at IS NULL
                   AND expires_at > NOW()'
            );

        $stmt->execute([
            'id' =>
                $resetId,
        ]);

        return $stmt->rowCount() === 1;
    }

    /**
     * Xóa các token/OTP reset đã hết hạn hoặc đã sử dụng.
     *
     * Hàm này có thể được gọi khi tạo OTP mới
     * hoặc định kỳ sau này.
     */
    public static function cleanupPasswordResetTokens(): int
    {
        $stmt =
            Database::connection()->prepare(
                'DELETE FROM password_resets
                 WHERE used_at IS NOT NULL
                    OR expires_at <= NOW()'
            );

        $stmt->execute();

        return $stmt->rowCount();
    }

    public static function usernameExists(
        string $username,
        ?int $exceptId = null
    ): bool {
        $sql =
            'SELECT COUNT(*)
             FROM users
             WHERE username = :username';

        $params = [
            'username' =>
                $username,
        ];

        if ($exceptId !== null) {
            $sql .=
                ' AND id != :id';

            $params['id'] =
                $exceptId;
        }

        $stmt =
            Database::connection()->prepare(
                $sql
            );

        $stmt->execute(
            $params
        );

        return (int)
            $stmt->fetchColumn()
            > 0;
    }

    public static function countAdmins(
        ?int $exceptId = null,
        bool $activeOnly = false
    ): int {
        $sql =
            'SELECT COUNT(*)
             FROM users
             WHERE role = :role';

        $params = [
            'role' =>
                'admin',
        ];

        if ($exceptId !== null) {
            $sql .=
                ' AND id != :id';

            $params['id'] =
                $exceptId;
        }

        if ($activeOnly) {
            $sql .=
                ' AND status = :status';

            $params['status'] =
                'active';
        }

        $stmt =
            Database::connection()->prepare(
                $sql
            );

        $stmt->execute(
            $params
        );

        return (int)
            $stmt->fetchColumn();
    }

    public static function delete(
        int $id
    ): bool {
        $stmt =
            Database::connection()->prepare(
                'DELETE FROM users
                 WHERE id = :id'
            );

        return $stmt->execute([
            'id' =>
                $id,
        ]);
    }
}