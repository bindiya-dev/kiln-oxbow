# DESIGN.md

## 11.1 Why does passing the held-map by reference into a read-only helper disable copy-on-write? When would you accept that cost?

A normal PHP array can use copy-on-write. If a helper receives the array
by value, PHP can share the underlying zval until a write requires a
copy.

Passing the held-map by reference creates an alias to the original
variable. The helper can mutate the caller's array through that
reference, so the normal copy-on-write isolation is no longer available
in the same way.

I would accept the reference cost when the helper intentionally needs to
update the live held-map in place and avoiding a potentially large array
copy is important. I would avoid it for read-only calculations.

## 11.2 What happens to zval refcount when a generator yields an array of Line objects, and the caller only reads it? Why is that different from yielding &\$held?

When a generator yields an array of Line objects normally, the yielded
value is shared using PHP's normal zval/reference-counting and
copy-on-write rules. A caller that only reads the value does not need to
trigger a mutation copy.

Yielding `&$held` is different because it explicitly yields a reference
to the live variable. The consumer can mutate the same storage owned by
the generator. That creates aliasing and disables the normal read-only
separation expected from copy-on-write.

For this engine, normal yielded values are preferable unless mutation of
the generator's state is deliberately part of the API.

## 11.3 Why is DateTime (mutable) a bug in this engine even if you never call modify()? Give a concrete failure with Clock.

The engine needs a Clock whose returned instant can safely be passed
around without another component changing the Clock's value.

`DateTime` is mutable. A caller could receive the same object and call a
mutating method such as `modify()` or `setTimezone()`. That could change
the value observed by another part of the engine.

For example, a Clock returns a mutable `DateTime` representing 02:30
Asia/Kolkata. One component receives it and changes it to 04:30. A later
quiet-hour check using the same object could incorrectly decide that the
engine is outside the freeze window.

`DateTimeImmutable` prevents this class of accidental shared-state
mutation.

## 11.4 Explain why PLATE ranks after CUP in the worked example, using the Splice-8 keys, not vibes.

Both `PLATE` and `CUP` are odd-length SKUs, so both enter the odd
partition.

Their last-three keys are:

``` text
CUP   -> CUP
PLATE -> ATE
```

The comparator uses reverse lexicographic order for this key, so `CUP`
ranks before `PLATE` because `CUP` is greater than `ATE` in that
descending comparison.

Therefore `PLATE` cannot rank before `CUP`. It appears later in the
required order.

## 11.5 Why SQLite3 and not PDO for this task?

The brief explicitly requires the `ext-sqlite3` extension and the PHP
`SQLite3` class. The storage implementation therefore uses the API the
assessment asks the candidate to demonstrate.

SQLite also gives the required transactional and locking primitives for
the single-file database. The implementation can use a SQLite
transaction/locking strategy such as `BEGIN IMMEDIATE` to protect the
stock check and reservation update from concurrent opens.

PDO is not used because it is outside the specified storage API for this
assessment.

## 11.6 Quiet hour is 02:00--04:00 Asia/Kolkata. What happens at 04:00:00.000 exactly, and why did we define it as exclusive on the end?

At exactly 04:00:00.000, the engine is outside quiet hour.

The interval is `[02:00:00, 04:00:00)`: the start is inclusive and the
end is exclusive. This gives a precise boundary with no overlap between
the quiet-hour interval and normal operation starting at 04:00.

Therefore a Normal-priority open at exactly 04:00:00.000 is allowed,
assuming stock is available.

## 11.7 If commit writes the envelope and the process dies before the snapshot UPDATE, how does replayKiln restore thimbles without double-ticking?

The event log is the source of truth. A successful commit first produces
the committed event containing the state change.

If the process dies before the disposable snapshot is updated, recovery
starts from the log and replays that commit event. Replay applies the
commit transition once, including the one thimble tick per touched SKU.

The snapshot is not treated as authoritative, so it does not matter that
its update was interrupted.

Replay must also avoid applying the same event twice. Each envelope is
consumed once in the replay stream, and the state transition represented
by that envelope is applied once.

## 11.8 Quote the Splice-8 order from section 6.1 in full. Then state, in one sentence, whether "08" is processed before BOWL and why.

Required Splice-8 order:

``` text
MUG, JAR, CUP, PLATE, 8, BOWL, VASE, 08
```

`08` is not processed before `BOWL` because both are in the even-length
partition and `BOWL` has the reverse-lexicographically greater
last-three key `OWL`, while `08` is padded to `!08`, so `BOWL` ranks
first.
