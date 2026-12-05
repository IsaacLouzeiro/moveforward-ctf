module.so: module.c redismodule.h
	gcc -O2 -fPIC -std=gnu99 -shared -o module.so module.c

clean:
	rm -f module.so
